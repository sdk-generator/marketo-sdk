<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\ObjectField;
use \TypedArray\TypedCollection;

final class ObjectMetaDataFields extends TypedCollection
{
    protected ObjectField $type;
}
