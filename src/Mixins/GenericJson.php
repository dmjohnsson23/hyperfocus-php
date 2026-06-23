<?php
namespace DMJohnson\Hyperfocus\Mixins;

use Psr\Http\Message\ResponseInterface;

/**
 * This trait implements JSON support using the built-in PHP functions, using no particular JSON schema.
 * 
 * This is just a raw exposition of the resource object using `json_encode`. No fancy frills, no JSON hypertext 
 * standard, just a fully bespoke format. Intended for simple use cases.
 *
 * @mixin \DMJohnson\Hyperfocus\Controller
 */
trait GenericJson{
    protected function renderJson(): ResponseInterface{
        $this->setBody($this->resource);
        return $this->response;
    }

    protected function encodeJson($object):string{
        return json_encode($object);
    }
}