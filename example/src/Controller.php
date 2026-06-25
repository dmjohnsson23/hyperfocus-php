<?php
namespace Example;

use Override;
use DMJohnson\Hyperfocus\Controller as HyperfocusController;
use DMJohnson\Hyperfocus\Mixins\GenericJson;
use DMJohnson\Hyperfocus\Mixins\GuzzleForPsr7;
use DMJohnson\Hyperfocus\Mixins\SlimForRouting;
use DMJohnson\Hyperfocus\Mixins\TwigForHtmlRendering;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

/**
 * This controller is used as the base of all others, and is the best place to put all your "boilerplate".
 */
abstract class Controller extends HyperfocusController{
    // These mixins provide the majority of the integration glue we need
    use GuzzleForPsr7;
    use SlimForRouting;
    use TwigForHtmlRendering;
    use GenericJson;

    #[Override]
    protected function createTwigEnvironment(){
        // You could also return an existing Twig environment here, but for the example we'll just create one.
        // This method will only be called at most once per-controller.
        $loader = new FilesystemLoader(__DIR__);
        $twig = new Environment($loader, [
            'cache' => false,
            'debug' => true,
        ]);
        // Although we're not using Slim's Twig middleware, we do still want to associated extension
        $twig->addExtension(new \Slim\Views\TwigExtension());
        // We'll also add the debug extension for this example
        $twig->addExtension(new \Twig\Extension\DebugExtension());
        return $twig;
    }

    #[Override]
    protected function getTemplateName(){
        // We're mapping twig paths to class paths so templates can live next to controllers
        return str_replace('\\', '/', substr(get_called_class(), 8)).'.twig';
    }

    #[Override]
    protected function getErrorController(int $statusCode, array $extra=[]): Controller{
        return new ErrorController();
    }
}