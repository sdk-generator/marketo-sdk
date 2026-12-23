<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\FlowStep;
use \TypedArray\TypedCollection;

final class FlowSteps extends TypedCollection
{
    protected FlowStep $type;
}
