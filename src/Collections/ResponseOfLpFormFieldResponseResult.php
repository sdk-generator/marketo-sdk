<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\LpFormFieldResponse;
use \TypedArray\TypedCollection;

final class ResponseOfLpFormFieldResponseResult extends TypedCollection
{
    protected LpFormFieldResponse $type;
}
