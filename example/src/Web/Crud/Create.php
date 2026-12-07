<?php
namespace Example\Web\Crud;

use DMJohnson\Hyperfocus\HttpEncodableException;
use DMJohnson\Hyperfocus\Mixins\ReturnsToFormOnError;
use Example\Controller;
use Override;
use Psr\Http\Message\ResponseInterface;

class Create extends Controller{
    // If an HTML submission is rejected, go back to this form (with the user's input and the errors). JSON clients get
    // a plain 422 with the errors instead.
    use ReturnsToFormOnError;
    protected function getFormController(): string{ return CreateForm::class; }

    #[Override]
    protected function process(){
        // Use the POST data to do whatever is needed
        $post = $this->request->getParsedBody();

        if (trim($post['name'] ?? '') === ''){
            throw new HttpEncodableException('Please fix the errors and try again', 422, [
                'errors'=>['name'=>'Name is required'],
                'input'=>$post,
            ]);
        }

        // Stand-in for actually saving something
        $this->resource->id = '/crud/thing1';
        $this->resource->data = ['name'=>$post['name']];
    }

    #[Override]
    protected function renderHtml(): ResponseInterface{
        // With HTML, it's generally expected to redirect instead just of displaying a success 
        // message.
        $this->setRedirect($this->resource->id);
        return $this->response;
    }
}