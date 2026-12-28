<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\ObjectLinkableObject;
use \TypedArray\TypedCollection;

final class ObjectLinkableObjectArray extends TypedCollection
{
    protected ObjectLinkableObject $type;
}
