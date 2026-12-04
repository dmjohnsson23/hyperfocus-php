<?php
namespace DMJohnson\Hyperfocus;

use Exception;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Throwable;

/**
 * Base class for controllers
 */
abstract class Controller{
    protected ServerRequestInterface $request;
    protected ResponseInterface $response;
    protected Resource $resource;
    /** Random extra data we need to hang onto */
    protected array $extra;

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
        'text/html' => 'renderHtml',
        'application/json' => 'renderJson',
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
    protected function processExceptionRoutingMixin(Throwable $exception){return null;}
    protected function initHtmlRenderingMixin(){}
    protected function preExecHtmlRenderingMixin(){}
    protected function postExecHtmlRenderingMixin(){}
    protected function processExceptionHtmlRenderingMixin(Throwable $exception){return null;}
    protected function initPsr7Mixin(){}
    protected function preExecPsr7Mixin(){}
    protected function postExecPsr7Mixin(){}
    protected function processExceptionPsr7Mixin(Throwable $exception){return null;}

    public function __construct(){
        $this->resource = new Resource();
        $this->extra = [];
        $this->initRoutingMixin();
        $this->initHtmlRenderingMixin();
        $this->initPsr7Mixin();
    }

    /** 
     * Setup function called at the beginning of `execute()`.
     */
    protected function preExec(){
        $this->selectContentType();
        $this->preExecPsr7Mixin();
        $this->preExecRoutingMixin();
        $this->preExecHtmlRenderingMixin();
    }

    /**
     * Cleanup function called at the end of `execute()`.
     */
    protected function postExec(){
        $this->postExecPsr7Mixin();
        $this->postExecRoutingMixin();
        $this->postExecHtmlRenderingMixin();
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
            $this->preExec();
            $this->process(...$args);
            return $this->render();
        }
        catch (Exception $e){
            [$code, $extra] = $this->processException($e);
            return $this->delegateToError($code, $extra);
        }
        finally{
            $this->postExec();
        }
    }

    /**
     * Ensure there is a response object
     */
    protected function ensureResponse($statusCode = 200, $reason = ''){
        if (!isset($this->response)) $this->response = $this->getResponseFactory()->createResponse($statusCode, $reason);
    }

    /**
     * Perform the main business logic of the controller.
     * 
     * This is the main function that will be overridden per controller.
     */
    abstract protected function process();

    /**
     * Process a PHP error or exception.
     * 
     * @return array{int,array<string,mixed>} The http status code to use, and any extra data to pass
     */
    protected function processException(Throwable $exception):array{
        if ($exception instanceof HttpEncodableException){
            return [
                $exception->getCode(), 
                [
                    'message'=>$exception->getMessage(), 
                    'exception'=>$exception, 
                    'exception_type'=>get_class($exception)
                ]
            ];
        }
        $result = $this->processExceptionRoutingMixin($exception);
        if (isset($result)) return $result;
        $result = $this->processExceptionHtmlRenderingMixin($exception);
        if (isset($result)) return $result;
        $result = $this->processExceptionPsr7Mixin($exception);
        if (isset($result)) return $result;
        return [
            500, 
            [
                'message'=>'An unknown error occurred', 
                'exception'=>$exception, 
                'exception_type'=>get_class($exception)
            ]
        ];
    }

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
        $renderFunction = $this->contentTypeRoutes[$this->selectedContentType];
        return $this->$renderFunction();
    }

    /**
     * Process and render an error, delegating to the appropriate error controller
     */
    protected function delegateToError(int $statusCode, array $extra=[]): ResponseInterface{
        $controller = $this->getErrorController($statusCode, $extra);
        $controller->ensureResponse($statusCode);
        $controller->request = $this->request;
        $controller->addExtraData($extra);
        $controller->addExtraDataValue('status_code', $statusCode);
        return $controller->execute();
    }

    /**
     * Render the resource as HTML
     */
    protected function renderHtml(): ResponseInterface{
        return $this->delegateToError(406, ['message'=>'This endpoint does not support HTML output']);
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
        return $this->delegateToError(406, ['message'=>'This endpoint does not support JSON output']);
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
     * Function to add the content body to a response using the available utilities for your PSR7 implementation.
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

    /**
     * Get the alternate controller that should be used
     */
    abstract protected function getErrorController(int $statusCode, array $extra=[]): Controller;

    /**
     * Add extra data which is not intended to be part of the resource, but may be needed elsewhere in the controller, 
     * or in any templates which will be rendered.
     */
    protected function addExtraData(array $data){
        $this->extra = array_merge($this->extra, $data);
    }

    /**
     * Add extra data which is not intended to be part of the resource, but may be needed elsewhere in the controller, 
     * or in any templates which will be rendered.
     */
    protected function addExtraDataValue(string $key, $value){
        $this->extra[$key] = $value;
    }
}