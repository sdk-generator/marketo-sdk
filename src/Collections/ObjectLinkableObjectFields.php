<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\ObjectLinkableObjectField;
use \TypedArray\TypedCollection;

final class ObjectLinkableObjectFields extends TypedCollection
{
    protected ObjectLinkableObjectField $type;
}
