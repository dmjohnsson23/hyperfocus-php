<?php
// Run this example using `php -S localhost:8888` while in this folder
require __DIR__ . '/../../vendor/autoload.php';

use Example\ErrorController;
use Example\Web\Home;
use Example\Web\Oops;
use Example\Web\OopsWithSlimHttpException;
use Example\Web\OopsWithStatus;
use Slim\Factory\AppFactory;

// Set up slim with all its built-in middlewares
$app = AppFactory::create();
$app->addBodyParsingMiddleware();
$app->addRoutingMiddleware();
$errorMiddleware = $app->addErrorMiddleware(true, true, true);

// Wire our Hyperfocus error handler into Slim
ErrorController::wireSlimErrorMiddleware($errorMiddleware);

// Add controllers as Slim routes
$app->get('/', Home::class);
$app->get('/oops', Oops::class);
$app->get('/oops-with-status', OopsWithStatus::class);
$app->get('/oops-with-slim', OopsWithSlimHttpException::class);

// Run the app
$app->run();