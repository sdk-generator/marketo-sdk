<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\ErrorsData;
use \TypedArray\TypedCollection;

final class ErrorsDataArray extends TypedCollection
{
    protected ErrorsData $type;
}
