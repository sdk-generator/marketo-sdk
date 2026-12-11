<?php

declare(strict_types=1);

namespace MarketoSDK\Enums;

/**
 * Type of qualification rule. Defaults to 'once'
 *
 * Used by:
 * - SmartCampaignResponse.QualificationRuleType
 * - SmartCampaignResponseWithFlow.QualificationRuleType
 */
enum QualificationRuleTypeEnum: string
{
    case Any = 'any';
    case Interval = 'interval';
    case Once = 'once';
}
