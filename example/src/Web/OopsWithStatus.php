<?php
namespace Example\Web;

use DMJohnson\Hyperfocus\HttpEncodableException;
use Example\Controller;
use Override;

class OopsWithStatus extends Controller{
    #[Override]
    protected function process(){
        throw new HttpEncodableException('This is an example error that allows setting the status', 403);
    }
}