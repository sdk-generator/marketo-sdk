<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\ErrorCount;
use \TypedArray\TypedCollection;

final class ErrorsDataErrors extends TypedCollection
{
    protected ErrorCount $type;
}
