<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\Error;
use \TypedArray\TypedCollection;

final class ResponseOfCustomObjectTypeFieldDataTypesErrors extends TypedCollection
{
    protected Error $type;
}
