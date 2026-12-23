<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\LpFormResponse;
use \TypedArray\TypedCollection;

final class ResponseOfLpFormResponseResult extends TypedCollection
{
    protected LpFormResponse $type;
}
