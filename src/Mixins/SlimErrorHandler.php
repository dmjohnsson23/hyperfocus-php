<?php
namespace DMJohnson\Hyperfocus\Mixins;

use DMJohnson\Hyperfocus\HttpEncodableException;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Exception\HttpException;
use Slim\Middleware\ErrorMiddleware;
use Throwable;

/**
 * This trait allows using the controller as a Slim error handler.
 * 
 * Create a subclass of your base controller which uses this trait
 * 
 * ```php
 * 
 * class MyErrorController extends MyBaseController{
 *     use SlimErrorHandler;
 * }
 * 
 * $app = AppFactory::create();
 * $errorMiddleware = $app->addErrorMiddleware(true, true, true);
 * $errorMiddleware->setDefaultErrorHandler(MyErrorController::class)
 * ```
 *
 * @mixin \DMJohnson\Hyperfocus\Mixins\SlimForRouting
 */
trait SlimErrorHandler{
    /**
     * Wire this error handler into the Slim error handler middleware.
     * 
     * @param ErrorMiddleware $errorMiddleware The middleware to wire into
     * @param null|string|string[] $typeOrTypes If null, wire the default handler. If not, will be passed to `$errorMiddleware->setErrorHandler()`.
     * @param bool $handleSubclasses This will also be passed to `$errorMiddleware->setErrorHandler()` if `$typeOrTypes` is not null.
     */
    public static function wireSlimErrorMiddleware($errorMiddleware, $typeOrTypes = null, bool $handleSubclasses = false){
        if (is_null($typeOrTypes)){
            $errorMiddleware->setDefaultErrorHandler([get_called_class(), 'handleSlimError']);
        }
        else{
            $errorMiddleware->setErrorHandler($typeOrTypes, [get_called_class(), 'handleSlimError'], $handleSubclasses);
        }
    }

    public function handleSlimError(
        ServerRequestInterface $request,
        Throwable $exception,
        bool $displayErrorDetails,
        bool $logErrors,
        bool $logErrorDetails
    ): ResponseInterface{
        $this->request = $request;
        $this->response = $this->getResponseFactory()->createResponse();
        $this->args = [];
        [$code, $extra] = $this->processException($exception);
        $this->setStatus($code);
        $this->addExtraData($extra);
        $this->addExtraDataValue('status_code', $code);
        $this->addExtraDataValue('display_details', $displayErrorDetails);
        $this->addExtraDataValue('log_errors', $logErrors);
        $this->addExtraDataValue('log_error_details', $logErrorDetails);
        return $this->execute();
    }

    // Just to fulfil controller interface. Does nothing, but can be overridden if additional processing is wanted.
    public function process(){}

    public function execute(...$args): ResponseInterface{
        try{
            $this->preExec();
            $this->process(...$args);
            return $this->render();
        }
        // Deliberately leave off catch clause to prevent infinite loop
        finally{
            $this->postExec();
        }
    }
}