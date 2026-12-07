<?php
namespace DMJohnson\Hyperfocus\Mixins;

use Psr\Http\Message\ResponseInterface;

/**
 * This trait can be used to revert JSON support away from a specific controller that is meant to be HTML-only
 *
 * @mixin \DMJohnson\Hyperfocus\Controller
 */
trait ForbidJson{
    protected function renderJson(): ResponseInterface{
        return $this->delegateToError(406, ['message'=>'This endpoint does not support JSON output']);
    }
}