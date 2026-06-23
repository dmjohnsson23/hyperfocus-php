<?php
namespace DMJohnson\Hyperfocus\Mixins;

use Twig\Environment;
use Psr\Http\Message\ResponseInterface;

/**
 * This trait implements plain Twig rendering.
 * 
 * Framework-specific variants may also exist that include framework Twig plugins. This mixin is just bare Twig.
 *
 * @mixin \DMJohnson\Hyperfocus\Controller
 */
trait TwigForHtmlRendering{
    /**
     * The global Twig environment
     */
    protected Environment $twig;

    /**
     * Extra non-resource data that will be passed to the template
     */
    protected array $templateData;

    /**
     * Implement this method to return the Twig template
     * 
     * @return string
     */
    protected abstract function getTemplateName();

    /**
     * Implement this method to return the Twig template used for errors
     * 
     * @return string
     */
    protected abstract function getErrorTemplateName(int $statusCode);

    /**
     * Implement this methods to return the Twig environment to use for Twig rendering.
     * 
     * This method will be called only once on initializing the controller, and the result will be saved to `static::$twig`.
     * 
     * @return Environment
     */
    protected abstract function getTwigEnvironment();

    protected function initHtmlRenderingMixin(){
        $this->templateData = [];
        if (empty($this->twig)) $this->twig = $this->getTwigEnvironment();
    }

    /**
     * Add extra data to be passed to the Twig template
     */
    protected function addTemplateData(array $data){
        $this->templateData = array_merge($this->templateData, $data);
    }

    /**
     * Add extra data to be passed to the Twig template
     */
    protected function addTemplateDataValue(string $key, $value){
        $this->templateData[$key] = $value;
    }

    protected function renderHtml(): ResponseInterface{
        $this->setBody($this->twig->render(
            $this->getTemplateName(),
            [
                'resource'=>$this->resource,
                ...$this->templateData
            ]
        ));
        return $this->response;
    }

    protected function renderErrorHtml(int $statusCode, string $message, ?string $debug=null): ResponseInterface{
        $this->setStatus($statusCode);
        $this->setBody($this->twig->render(
            $this->getErrorTemplateName($statusCode),
            [
                'status_code'=>$statusCode,
                'message'=>$message,
                'debug'=>$debug,
                ...$this->templateData
            ]
        ));
        return $this->response;
    }
}