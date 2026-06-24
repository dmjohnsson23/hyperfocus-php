<?php
namespace Example\Web;

use Example\Controller;
use Override;

class Home extends Controller{
    #[Override]
    protected function process(){
        $this->resource->data = [
            'message'=>'It works!'
        ];
    }
}