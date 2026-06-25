<?php
namespace Example\Web;

use Example\Controller;
use Override;
use RuntimeException;

class Oops extends Controller{
    #[Override]
    protected function process(){
        throw new RuntimeException('This is an example error to demonstrate error handling');
    }
}