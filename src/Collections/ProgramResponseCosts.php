<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\Costs;
use \TypedArray\TypedCollection;

final class ProgramResponseCosts extends TypedCollection
{
    protected Costs $type;
}
