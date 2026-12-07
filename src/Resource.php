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
    /** Problems with the current state of this resource, such as validation errors from a rejected submission */
    public ?array $errors;

    /**
     * Convenience function to build an index page resource (a list of same-typed item resources)
     * 
     * @param array $items The items to make a list of. If the keys are strings, they will be used as IDs.
     * @param ?string $type A URI representing the type of all the items
     */
    public static function makeIndexList(array $items, ?string $type = null){
        $list = [];
        foreach ($items as $key=>$value){
            $resource = new Resource();
            $resource->data = $value;
            if (is_string($key)) $resource->id = $key;
            if (isset($type)) $resource->type = $type;
            $list[] = $resource;
        }
        return $list;
    }
}