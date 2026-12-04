<?php
namespace Example;

use DMJohnson\Hyperfocus\Mixins\GenericJsonErrorSupplement;
use DMJohnson\Hyperfocus\Mixins\SlimErrorHandler;
use Override;

/**
 * This controller will be used for all errors.
 */
class ErrorController extends Controller{
    use SlimErrorHandler;
    use GenericJsonErrorSupplement;
    
    #[Override]
    protected function getTemplateName(){
        $statusCode = $this->response->getStatusCode();
        // We'll provide  custom templates for some statuses
        if (in_array($statusCode, [404])){
            return "Web/Error/Error$statusCode.twig";
        }
        // And a fallback for all the others
        return "Web/Error/GenericError.twig";
    }
}