<?php
namespace DMJohnson\Hyperfocus\Mixins;

use Psr\Http\Message\ResponseInterface;

/**
 * Use this trait in a controller that renders a form, so it can show the result of a rejected submission.
 *
 * Counterpart to `ReturnsToFormOnError`. The controller runs as normal (so it can load the item being edited, check
 * permissions, etc.). Then, if it was handed `errors` data, they are applied on top of its resource just before
 * rendering:
 *
 *  - `$resource->errors` is set to the `errors` data.
 *  - The `input` data, if any, is merged over `$resource->data`, so templates can always just read `resource.data.*`
 *    for field values, whether it's the first render or a re-render.
 *
 * With no errors (a normal request for the form), this does nothing. The response keeps the failure's status code
 * (e.g. 422).
 *
 * @mixin \DMJohnson\Hyperfocus\Controller
 */
trait ShowsFormErrors{
    protected function render(): ResponseInterface{
        if (isset($this->extra['errors'])){
            $this->resource->errors = $this->extra['errors'];
            if (isset($this->extra['input']) && is_array($this->extra['input'])){
                $data = $this->resource->data ?? [];
                $this->resource->data = is_array($data)
                    ? [...$data, ...$this->extra['input']]
                    : $this->extra['input'];
            }
        }
        return parent::render();
    }
}
