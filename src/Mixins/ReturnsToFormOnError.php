<?php
namespace DMJohnson\Hyperfocus\Mixins;

use Psr\Http\Message\ResponseInterface;

/**
 * Use this trait in a controller that handles form submissions, so that a rejected HTML submission goes back to the
 * form instead of showing a generic error page.
 *
 * Implement `getFormController()` to name the controller that renders the form, then fail by throwing an
 * `HttpEncodableException` whose extra data includes `errors` (and, typically, `input`):
 *
 * ```php
 * class Create extends BaseController{
 *     use ReturnsToFormOnError;
 *     protected function getFormController(): string{ return CreateForm::class; }
 *
 *     protected function process(){
 *         $input = $this->request->getParsedBody();
 *         if ($errors = $this->validate($input)){
 *             throw new HttpEncodableException('Invalid input', 422, ['errors'=>$errors, 'input'=>$input]);
 *         }
 *         // ...
 *     }
 * }
 * ```
 *
 * The form controller is run with the same request and route arguments, and the failure's status code and extra data.
 * It should use `ShowsFormErrors` to apply the errors and input to its resource.
 *
 * Only HTML requests are sent back to the form. Other content types (e.g. JSON) still go through the normal error
 * controller, with the errors included if the error format supports it (see `GenericJsonErrorSupplement`). Failures
 * without `errors` data (e.g. a 404 or a crash) also go through the normal error controller.
 *
 * @mixin \DMJohnson\Hyperfocus\Controller
 */
trait ReturnsToFormOnError{
    /**
     * Get the class name of the controller to go back to when an HTML submission is rejected.
     *
     * @return class-string<\DMJohnson\Hyperfocus\Controller>
     */
    abstract protected function getFormController(): string;

    protected function renderHtmlError(int $statusCode, array $extra=[]): ResponseInterface{
        if (isset($extra['errors'])){
            $formController = $this->getFormController();
            return $this->delegateTo(new $formController(), $statusCode, $extra);
        }
        return parent::renderHtmlError($statusCode, $extra);
    }
}
