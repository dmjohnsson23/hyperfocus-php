<?php
namespace Example\Web\Crud;

use DMJohnson\Hyperfocus\Mixins\ForbidJson;
use DMJohnson\Hyperfocus\Mixins\ShowsFormErrors;
use Example\Controller;
use Override;

class EditForm extends Controller{
    // Quick and easy way to disable JSON output for this resource, as it's not particularly relevant
    use ForbidJson;
    // Show the errors and the user's input when a submission is rejected
    use ShowsFormErrors;

    #[Override]
    protected function process(){
        $this->addExtraDataValue('title', 'Edit Cruddy Thing 1');
        $this->resource->data = ['name'=>'Thing 1'];
        $this->resource->links = [
            'index'=>'/crud',
            'canonical'=>'/crud/thing1',
        ];
    }
}