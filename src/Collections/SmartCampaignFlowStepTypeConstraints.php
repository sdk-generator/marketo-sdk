<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\RuleConstraint;
use \TypedArray\TypedCollection;

final class SmartCampaignFlowStepTypeConstraints extends TypedCollection
{
    protected RuleConstraint $type;
}
