<?php
namespace DMJohnson\Hyperfocus\Mixins;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/**
 * This trait allows using the controller as a Slim route controller.
 * 
 * Pass the controller class to the router in place of a function:
 * 
 * ```php
 * $app = AppFactory::create();
 * $app->addBodyParsingMiddleware();
 * $app->addRoutingMiddleware();
 * $errorMiddleware = $app->addErrorMiddleware(Config::DEV_MODE, true, true);

 * $app->get('/', HomeController::class);
 * $app->get('/something', SomethingController::class);
 * 
 * $app->run();
 * ```
 *
 * @mixin \DMJohnson\Hyperfocus\Controller
 */
trait SlimForRouting{
    protected array $args;

    public function __invoke(ServerRequestInterface $request, ResponseInterface $response, $args){
        $this->request = $request;
        $this->response = $response;
        $this->args = $args;
        return $this->execute();
    }
}