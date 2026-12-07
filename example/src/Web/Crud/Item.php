<?php
namespace Example\Web\Crud;

use Example\Controller;
use Override;

class Item extends Controller{
    #[Override]
    protected function process(){
        $this->addExtraDataValue('title', 'Cruddy Thing 1');
        $this->resource->data = ['name'=>'Thing 1'];
        $this->resource->links = ['index'=>'/crud'];
        if (true){
            // Checks (e.g. permissions, locked resource, business logic around allowed actions) 
            // happens here. The presence of named links is used in the template as an indicator 
            // that the action is allowed.
            $this->resource->links['edit-form'] = '/crud/'.$this->args['id'].'/edit';
        };
    }
}