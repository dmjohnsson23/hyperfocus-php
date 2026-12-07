<?php
namespace DMJohnson\Hyperfocus\Mixins;
use DMJohnson\Hyperfocus\Controller;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Exception\HttpException;
use Throwable;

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

    protected function delegateRoutingMixin(Controller $target){
        // So that e.g. `/thing/{id}` still works when delegating to another controller
        if (property_exists($target, 'args')) $target->args = $this->args;
    }

    public function processExceptionRoutingMixin(Throwable $exception){
        if ($exception instanceof HttpException){
            return [
                $exception->getCode(), 
                [
                    'message'=>$exception->getMessage(), 
                    'description'=>$exception->getDescription(),
                    'title'=>$exception->getTitle(),
                    'exception'=>$exception, 
                    'exception_type'=>get_class($exception)
                ]
            ];
        }
        return null;
    }
}