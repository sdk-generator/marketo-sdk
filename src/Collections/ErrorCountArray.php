<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\ErrorCount;
use \TypedArray\TypedCollection;

final class ErrorCountArray extends TypedCollection
{
    protected ErrorCount $type;
}
