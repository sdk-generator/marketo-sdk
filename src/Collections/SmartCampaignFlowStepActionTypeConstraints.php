<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\RuleConstraint;
use \TypedArray\TypedCollection;

final class SmartCampaignFlowStepActionTypeConstraints extends TypedCollection
{
    protected RuleConstraint $type;
}
