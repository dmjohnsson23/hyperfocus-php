<?php
namespace Example\Web\Crud;

use DMJohnson\Hyperfocus\Mixins\ForbidJson;
use DMJohnson\Hyperfocus\Mixins\ShowsFormErrors;
use Example\Controller;
use Override;

class CreateForm extends Controller{
    // Quick and easy way to disable JSON output for this resource, as it's not particularly relevant
    use ForbidJson;
    // Show the errors and the user's input when a submission is rejected
    use ShowsFormErrors;

    #[Override]
    protected function process(){
        $this->addExtraDataValue('title', 'New cruddy thing');
        $this->resource->links = ['index'=>'/crud'];
    }
}