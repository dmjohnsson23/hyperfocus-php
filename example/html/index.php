<?php
// Run this example using `php -S localhost:8888` while in this folder
require __DIR__ . '/../../vendor/autoload.php';

use Example\ErrorController;
use Example\Web\Home;
use Example\Web\Oops;
use Example\Web\OopsWithSlimHttpException;
use Example\Web\OopsWithStatus;
use Example\Web\Crud;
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

// We'll use some CRUD
$app->get('/crud', Crud\Collection::class);
$app->get('/crud/new', Crud\CreateForm::class);
$app->post('/crud', Crud\Create::class); // Proper route
$app->post('/crud/new', Crud\Create::class); //Fallback
$app->get('/crud/{id}', Crud\Item::class);
$app->get('/crud/{id}/edit', Crud\EditForm::class);
$app->put('/crud/{id}', Crud\Edit::class); // Proper Route
$app->post('/crud/{id}/edit', Crud\Edit::class); // Fallback
$app->delete('/crud/{id}', Crud\Delete::class); // Proper Route
$app->post('/crud/{id}/delete', Crud\Delete::class); // Fallback


// Run the app
$app->run();