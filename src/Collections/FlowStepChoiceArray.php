<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\FlowStepChoice;
use \TypedArray\TypedCollection;

final class FlowStepChoiceArray extends TypedCollection
{
    protected FlowStepChoice $type;
}
