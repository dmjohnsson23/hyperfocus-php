<?php
namespace Example\Web;

use Example\Controller;
use Override;

class Home extends Controller{
    #[Override]
    protected function process(){
        // The resource data is the real data that will be included in both HTML and JSON
        $this->resource->data = [
            'message'=>'It works!'
        ];
        // Extra template data can also be added for use in your HTML template
        $this->addExtraDataValue('title', 'Home Page');
        $this->addExtraDataValue('tip', 'Tip: now try fetching this page with "Accept: application/json"');
    }
}