<?php
namespace DMJohnson\Hyperfocus\Mixins;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Implements the necessary method to treat your controller as a PSR-15 Request Handler.
 * 
 * Note that you still need to specify that your base controller implements `RequestHandlerInterface`
 *
 * @mixin \DMJohnson\Hyperfocus\Controller
 */
trait Psr15CompatibleRouting{
    public function handle(ServerRequestInterface $request){
        $this->request = $request;
        $this->response = $this->getResponseFactory()->createResponse();
        return $this->execute();
    }

}