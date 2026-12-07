<?php
namespace DMJohnson\Hyperfocus;

use Exception;
use Throwable;

/**
 * An exception that can be translated into an HTTP response.
 *
 * The exception code is used as the HTTP status code. Any `$extra` data is merged into the controller's extra data
 * when the error is handled, making it available to error templates and to whichever controller ends up rendering
 * the error (for example, a form controller re-rendering itself with validation errors).
 */
class HttpEncodableException extends Exception{
    /**
     * @param array<string,mixed> $extra Extra data to expose to whatever renders this error.
     */
    public function __construct(
        string $message = '',
        int $code = 0,
        public readonly array $extra = [],
        ?Throwable $previous = null
    ){
        parent::__construct($message, $code, $previous);
    }
}
