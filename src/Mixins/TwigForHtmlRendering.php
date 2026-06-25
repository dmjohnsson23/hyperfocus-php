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
     * Implement this method to return the Twig template
     * 
     * @return string
     */
    protected abstract function getTemplateName();

    /**
     * Implement this methods to return the Twig environment to use for Twig rendering.
     * 
     * This method will be called to initialize the environment the first time `getTwigEnvironment()` is called.
     * 
     * @return Environment
     */
    protected abstract function createTwigEnvironment();

    /** 
     * Get the current twig environment, creating it if needed.
     * 
     * @return Environment
     */
    protected function getTwigEnvironment(){
        if (empty($this->twig)) $this->twig = $this->createTwigEnvironment();
        return $this->twig;
    }

    protected function renderHtml(): ResponseInterface{
        $this->setBody($this->getTwigEnvironment()->render(
            $this->getTemplateName(),
            [
                'resource'=>$this->resource,
                ...$this->extra
            ]
        ));
        return $this->response;
    }
}