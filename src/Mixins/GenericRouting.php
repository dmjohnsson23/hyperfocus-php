<?php
namespace DMJohnson\Hyperfocus\Mixins;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/**
 * This trait implements a generic callable syntax that can simplify integration with standalone 
 * router libraries, like Aura router.
 * 
 * You can call using either the static `invoke()` method, or instantiate the object and call the 
 * controller object itself as a function. Both are identical; choose whichever is easier for your 
 * use case.
 * 
 * Example with Aura router: (Other routers will be similar)
 * 
 * ```php
 * // Define routes
 * $routerContainer = new RouterContainer();
 * Application::$router = $routerContainer;
 * $map = $routerContainer->getMap();
 * $map->get('home', '/', HomeController::class)
 * $map->get('something', '/something', SomethingController::class)
 * // Create a request object and match a route
 * $matcher = $routerContainer->getMatcher();
 * $request = ServerRequest::fromGlobals();
 * $route = $matcher->match($request);
 * // If we failed to match a route
 * if ($route === false) {
 *     // Handle failed route
 * }
 * // We successfully matched a route; call the controller
 * $response = $route->handler::invoke($request);
 * ```
 *
 * @mixin \DMJohnson\Hyperfocus\Controller
 */
trait GenericRouting{
    public function __invoke(ServerRequestInterface $request, ?ResponseInterface $response = null){
        $this->request = $request;
        $this->response = $response; // TODO PSR7 should implement a way to make this if it's null
        return $this->execute();
    }

    public static function invoke(ServerRequestInterface $request, ?ResponseInterface $response = null){
        $self = new static();
        return $self($request, $response);
    }
}