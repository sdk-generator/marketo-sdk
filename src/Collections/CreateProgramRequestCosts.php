<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\CostRequest;
use \TypedArray\TypedCollection;

final class CreateProgramRequestCosts extends TypedCollection
{
    protected CostRequest $type;
}
