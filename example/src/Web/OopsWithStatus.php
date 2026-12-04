<?php
namespace Example\Web;

use DMJohnson\Hyperfocus\HttpEncodableException;
use Example\Controller;
use Override;

class OopsWithStatus extends Controller{
    #[Override]
    protected function process(){
        throw new HttpEncodableException('Hyperfocus has its own HTTP exceptions too!', 403);
    }
}