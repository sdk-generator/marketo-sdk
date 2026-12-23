<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\FormVisibilityRuleDTO;
use \TypedArray\TypedCollection;

final class FormFieldVisibilityRuleResponseRules extends TypedCollection
{
    protected FormVisibilityRuleDTO $type;
}
