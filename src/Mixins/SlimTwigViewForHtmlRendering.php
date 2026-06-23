<?php
namespace DMJohnson\Hyperfocus\Mixins;

use Slim\Views\Twig;
use Psr\Http\Message\ResponseInterface;

/**
 * Use the Slim Twig View for rendering rather than plain Twig.
 * 
 * Extension of the TwigForHtmlRendering mixin.
 */
trait SlimTwigViewForHtmlRendering{
    use TwigForHtmlRendering;

    protected Twig $twigView;

    protected function getTwigEnvironment(){
        $this->twigView = Twig::fromRequest($this->request);
        return $this->twigView->getEnvironment();
    }

    protected function renderHtml(): ResponseInterface{
        return $this->twigView->render(
            $this->response,
            $this->getTemplateName(),
            [
                'resource'=>$this->resource,
                ...$this->templateData
            ]
        )->withHeader('Content-Type', 'text/html');
    }

    protected function renderErrorHtml(int $statusCode, string $message, ?string $debug=null): ResponseInterface{
        $this->setStatus($statusCode);
        return $this->twigView->render(
            $this->response,
            $this->getErrorTemplateName(),
            [
                'status_code'=>$statusCode,
                'message'=>$message,
                'debug'=>$debug,
                ...$this->templateData
            ]
        )->withHeader('Content-Type', 'text/html');
    }
}