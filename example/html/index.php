<?php
require __DIR__ . '/../../vendor/autoload.php';

use Example\Web\Home;
use Slim\Factory\AppFactory;
use Slim\Views\Twig;
use Slim\Views\TwigMiddleware;

// Boilerplate to set up Slim
$app = AppFactory::create();
$app->addBodyParsingMiddleware();
$app->addRoutingMiddleware();
$twig = Twig::create(__DIR__ . '/../src', [
    'cache' => false,
    'debug' => true,
]);
$twig->addExtension(new \Twig\Extension\DebugExtension());
$app->add(TwigMiddleware::create($app, $twig));
$errorMiddleware = $app->addErrorMiddleware(true, true, true);

// Add controllers as Slim routes
$app->get('/', Home::class);

// Run the app
$app->run();