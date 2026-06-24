<?php
namespace DMJohnson\Hyperfocus;

use Exception;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\StreamFactoryInterface;

/**
 * Base class for controllers
 */
abstract class Controller{
    protected ServerRequestInterface $request;
    protected ResponseInterface $response;
    protected Resource $resource;

    /**
     * The default content type to be used when the client does not specify.
     * 
     * The value must exactly match a key from `$contentTypeRoutes`
     */
    protected string $defaultContentType = 'text/html';
    /**
     * Lookup table of rendering method to be used for each content type.
     */
    protected array $contentTypeRoutes = [
        'text/html' => ['renderHtml', 'renderErrorHtml'],
        'application/json' => ['renderJson', 'renderErrorJson'],
    ];
    /**
     * The selected content type. 
     * 
     * Prefer using `setContentType` to changing this value manually. This keeps it in sync with the content-type 
     * header in the response.
     */
    protected ?string $selectedContentType;

    // Optional hooks for mixins
    protected function initRoutingMixin(){}
    protected function preExecRoutingMixin(){}
    protected function postExecRoutingMixin(){}
    protected function initHtmlRenderingMixin(){}
    protected function preExecHtmlRenderingMixin(){}
    protected function postExecHtmlRenderingMixin(){}
    protected function initPsr7Mixin(){}
    protected function preExecPsr7Mixin(){}
    protected function postExecPsr7Mixin(){}

    public function __construct(){
        $this->resource = new Resource();
        $this->initRoutingMixin();
        $this->initHtmlRenderingMixin();
        $this->initPsr7Mixin();
    }

    /**
     * Execute all controller functions.
     * 
     * Call this from the routing framework.
     * 
     * @param mixed ...$args Arbitrary arguments that will be passed to `process()`
     */
    public function execute(...$args): ResponseInterface{
        try{
            $this->selectContentType();
            $this->preExecPsr7Mixin();
            $this->preExecRoutingMixin();
            $this->preExecHtmlRenderingMixin();
            $this->process(...$args);
            $this->postExecPsr7Mixin();
            $this->postExecRoutingMixin();
            $this->postExecHtmlRenderingMixin();
            return $this->render();
        }
        catch (HttpEncodableException $e){
            return $this->renderError($e->getCode(), $e->getMessage(), "$e");
        }
        catch (Exception $e){
            return $this->renderError(500, 'An unknown error occurred', "$e");
        }
    }

    /**
     * Perform the main business logic of the controller.
     * 
     * This is the main function that will be overridden per controller.
     */
    abstract protected function process();

    /**
     * Use the Accept header to choose the content type
     */
    protected function selectContentType(){
        $header = explode(',', $this->request->getHeaderLine('Accept'));
        if (empty($header)){
            $this->setContentType($this->defaultContentType);
            return;
        }
        $prioritized = [];
        foreach ($header as $index=>$type){
            if (!preg_match('/^([-+_a-zA-Z0-9]+|\*)\/([-+_a-zA-Z0-9]+|\*)(?:;q=(\d?\.?\d{0,3}))?$/', $type, $match)){
                continue;
            }
            $prioritized[]=[
                // 0: Explicity q value
                isset($match[3]) ? floatval($match[3]) : 1,
                // 1: Specificity
                $type[2] === '*'
                    ? ($match[1] === '*' ? 0 : 1)
                    : 2,
                // 2: $index (to preserve existing ordering otherwise)
                $index,
                // 3: Convert to regex pattern
                '/^'.
                ($match[1] === '*' ? '[-+_a-zA-Z0-9]+' : $match[1]).
                '\/'.
                ($match[2] === '*' ? '[-+_a-zA-Z0-9]+' : $match[2]).
                '$/'
            ];
        }
        rsort($prioritized);
        foreach ($prioritized as $accept){
            $pattern = $accept[3];
            foreach ($this->contentTypeRoutes as $contentType=>$functions){
                if (preg_match($pattern, $contentType)){
                    $this->setContentType($contentType);
                    return;
                }
            }
        }
        // No acceptable content type found
        throw new HttpEncodableException('No acceptable content type found', 406);
    }

    /**
     * Render the body, delegating to the appropriate render function
     */
    protected function render(): ResponseInterface{
        if (!isset($this->selectedContentType)) $this->setContentType($this->defaultContentType);
        [$renderFunction, $errorFunction] = $this->contentTypeRoutes[$this->selectedContentType];
        return $this->$renderFunction();
    }

    /**
     * Render an error, delegating to the appropriate render function
     */
    protected function renderError(int $statusCode, string $message, ?string $debug=null): ResponseInterface{
        if (!isset($this->selectedContentType)) $this->setContentType($this->defaultContentType);
        [$renderFunction, $errorFunction] = $this->contentTypeRoutes[$this->selectedContentType];
        return $this->$errorFunction($statusCode, $message, $debug);
    }

    /**
     * Render the resource as HTML
     */
    protected function renderHtml(): ResponseInterface{
        return $this->renderErrorHtml(406, 'This endpoint does not support HTML output');
    }

    /**
     * Render the resource as partial HTML
     */
    protected function renderHtmlPartial(): ResponseInterface{
        return $this->renderHtml();
    }

    /**
     * Render the resource as JSON
     */
    protected function renderJson(): ResponseInterface{
        return $this->renderErrorJson(406, 'This endpoint does not support JSON output');
    }

    /**
     * Render and error as HTML
     */
    protected function renderErrorHtml(int $statusCode, string $message, ?string $debug=null): ResponseInterface{
        $this->setStatus($statusCode);
        $this->setBody('<!doctype html><head></head><body><p class="error">'.htmlspecialchars($message).'</p></body></html>');
        return $this->response;
    }

    /**
     * Render and error as partial HTML
     */
    protected function renderErrorHtmlPartial(int $statusCode, string $message, ?string $debug=null): ResponseInterface{
        $this->setStatus($statusCode);
        $this->setBody('<p class="error">'.htmlspecialchars($message).'</p>');
        return $this->response;
    }

    /**
     * Render and error as JSON
     */
    protected function renderErrorJson(int $statusCode, string $message, ?string $debug=null): ResponseInterface{
        $this->setStatus($statusCode);
        $this->setBody(['message'=>$message]);
        return $this->response;
    }

    /**
     * Set the HTTP status code
     */
    protected function setStatus(int $status, string $reason=''){
        $this->response = $this->response->withStatus($status, $reason);
    }

    /**
     * Function to add the content body to a response using the available utilities for you PSR7 implementation.
     * 
     * @param string $contentType The Content-Type header to send
     */
    protected function setContentType(string $contentType){
        $this->selectedContentType = $contentType;
        $this->response = $this->response->withHeader('Content-Type', $contentType);
    }

    /**
     * Function to add the content body to a response using the available utilities for you PSR7 implementation.
     * 
     * @param mixed $body The body to send. May be a string, JSON-encodable object, or whatever else you may want to use.
     */
    abstract protected function setBody($body);

    /**
     * Function to encode JSON payloads to a string
     * 
     * @param mixed $object
     */
    abstract protected function encodeJson($object):string;

    /**
     * Get a PSR17 response factory
     */
    abstract protected function getResponseFactory(): ResponseFactoryInterface;
    
    /**
     * Get a PSR17 stream factory
     */
    abstract protected function getStreamFactory(): StreamFactoryInterface;
}