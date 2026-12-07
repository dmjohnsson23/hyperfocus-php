<?php
namespace Example\Web\Crud;

use DMJohnson\Hyperfocus\Resource;
use Example\Controller;
use Override;

class Collection extends Controller{
    #[Override]
    protected function process(){
        $this->addExtraDataValue('title', 'CRUD Index');
        // This resource is a list of other resources. Map IDs (URLs) to data.
        // You could also build this by hand; this is just a convenience method.
        $this->resource->data = Resource::makeIndexList([
            '/crud/thing1'=>['name'=>'Thing 1'],
            '/crud/thing2'=>['name'=>'Thing 2'],
        ]);
        if (true){
            // Checks (e.g. permissions, locked resource, business logic around allowed actions) 
            // happens here. The presence of named links is used in the template as an indicator 
            // that the action is allowed.
            $this->resource->links = [
                'create-form'=>'/crud/new',
                'create'=>'/crud',
            ];
        }
    }
}