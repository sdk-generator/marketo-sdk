<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\RuleType;

/**
 * Type of the condition
 *
 * Used by:
 * - FlowStepChoiceRule.RuleType
 * - SmartListFilters.RuleType
 */
enum ChoiceRuleEnum: string
{
    case Activity = 'Activity';
    case Attribute = 'Attribute';
}
