<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\VisibilityRuleRequest;
use \TypedArray\TypedCollection;

final class FormFieldVisibilityRequestRules extends TypedCollection
{
    protected VisibilityRuleRequest $type;
}
