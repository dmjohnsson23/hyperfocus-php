<?php
namespace DMJohnson\Hyperfocus\Mixins;

use Psr\Http\Message\ResponseInterface;

/**
 * This trait implements a bespoke error format when JSON data is requested.
 * 
 * Not a standalone error handler; expected to be used in conjunction with an actual error handler
 * mixin which sets `$this->extra['message']`. If `$this->extra['errors']` is set (e.g. by throwing an
 * `HttpEncodableException` with `['errors'=>...]` as its extra data), it is included as `errors`.
 *
 * @mixin \DMJohnson\Hyperfocus\Controller
 */
trait GenericJsonErrorSupplement{
    protected function renderJson(): ResponseInterface{
        $body = [];
        if (isset($this->extra['message'])){
            $body['message'] = $this->extra['message'];
        }
        if (isset($this->extra['errors'])){
            $body['errors'] = $this->extra['errors'];
        }
        $this->setBody($body);
        return $this->response;
    }

    protected function encodeJson($object):string{
        return json_encode($object);
    }
}