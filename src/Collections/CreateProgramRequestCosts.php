<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\CostRequest;
use \TypedArray\TypedCollection;

final class CreateProgramRequestCosts extends TypedCollection
{
    protected CostRequest $type;
}
