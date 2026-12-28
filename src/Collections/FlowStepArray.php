<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\FlowStep;
use \TypedArray\TypedCollection;

final class FlowStepArray extends TypedCollection
{
    protected FlowStep $type;
}
