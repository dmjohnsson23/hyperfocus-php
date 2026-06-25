<?php
namespace Example\Web;

use Example\Controller;
use Override;
use Slim\Exception\HttpForbiddenException;

class OopsWithSlimHttpException extends Controller{
    #[Override]
    protected function process(){
        throw new HttpForbiddenException($this->request, "Slim's HTTP exceptions work too!");
    }
}