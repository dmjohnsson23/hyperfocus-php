<?php
namespace DMJohnson\Hyperfocus;

/**
 * Represents the actual resource being returned from the endpoint
 */
class Resource{
    /** A URI representing this resource */
    public ?string $id;
    /** A URI representing the type of this resource */
    public ?string $type;
    /** The actual data of this resource */
    public mixed $data;
    /** Related links for this resource, such as action URLs or a collection URL */
    public ?array $links;
}