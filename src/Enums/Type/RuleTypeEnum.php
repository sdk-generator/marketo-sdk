<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Type;

/**
 * Type of the rule
 *
 * Used by:
 * - SmartCampaignRuleType.Type
 * - SmartListRuleType.Type
 */
enum RuleTypeEnum: string
{
    case Activity = 'activity';
    case Attribute = 'attribute';
}
