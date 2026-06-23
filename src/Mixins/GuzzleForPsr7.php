<?php
namespace DMJohnson\Hyperfocus\Mixins;

use GuzzleHttp\Psr7\HttpFactory;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\ServerRequest;
use GuzzleHttp\Psr7\Utils as Psr7Utils;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\StreamInterface;

/**
 * This trait implements PSR-7 support using Guzzle
 *
 * @mixin \DMJohnson\Hyperfocus\Controller
 */
trait GuzzleForPsr7{
    protected function preExecPsr7Mixin(){
        if (!isset($this->request)) $this->request = ServerRequest::fromGlobals();
        if (!isset($this->response)) $this->response = new Response();
    }

    protected function setBody($body){
        if (!is_string($body) && !is_resource($body) && !$body instanceof StreamInterface){
            $body = $this->encodeJson($body);
        }
        $this->response = $this->response
            ->withBody(Psr7Utils::streamFor($body));
    }
    
    protected function getResponseFactory(): ResponseFactoryInterface{
        return new HttpFactory();
    }
    
    protected function getStreamFactory(): StreamFactoryInterface{
        return new HttpFactory();
    }
}