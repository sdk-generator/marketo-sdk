<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\FlowStepChoiceAttribute;
use \TypedArray\TypedCollection;

final class FlowStepChoiceAttributeArray extends TypedCollection
{
    protected FlowStepChoiceAttribute $type;
}
