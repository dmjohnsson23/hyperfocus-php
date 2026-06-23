<?php

use DMJohnson\Hyperfocus\Controller as HyperfocusController;
use DMJohnson\Hyperfocus\Mixins\GenericJson;
use DMJohnson\Hyperfocus\Mixins\GuzzleForPsr7;
use DMJohnson\Hyperfocus\Mixins\SlimForRouting;
use DMJohnson\Hyperfocus\Mixins\SlimTwigViewForHtmlRendering;
use Slim\Factory\AppFactory;

require __DIR__ . '/../vendor/autoload.php';

// Initialize out base controller
class Controller extends HyperfocusController{
    use GuzzleForPsr7;
    use SlimForRouting;
    use SlimTwigViewForHtmlRendering;
    use GenericJson;
}

$app = AppFactory::create();
$app->addBodyParsingMiddleware();
$app->addRoutingMiddleware();
$errorMiddleware = $app->addErrorMiddleware(true, true, true);