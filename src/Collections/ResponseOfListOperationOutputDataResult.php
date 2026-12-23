<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\ListOperationOutputData;
use \TypedArray\TypedCollection;

final class ResponseOfListOperationOutputDataResult extends TypedCollection
{
    protected ListOperationOutputData $type;
}
