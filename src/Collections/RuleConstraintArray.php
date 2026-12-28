<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\RuleConstraint;
use \TypedArray\TypedCollection;

final class RuleConstraintArray extends TypedCollection
{
    protected RuleConstraint $type;
}
