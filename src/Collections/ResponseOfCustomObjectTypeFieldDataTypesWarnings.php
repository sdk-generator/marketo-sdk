<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\Warning;
use \TypedArray\TypedCollection;

final class ResponseOfCustomObjectTypeFieldDataTypesWarnings extends TypedCollection
{
    protected Warning $type;
}
