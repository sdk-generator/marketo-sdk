<?php

declare(strict_types=1);

namespace MarketoSDK\Enums;

/**
 * Unit of measure of qualification rule. Only set when qualificationRuleType is 'interval'
 *
 * Used by:
 * - SmartCampaignResponse.QualificationRuleUnit
 * - SmartCampaignResponseWithFlow.QualificationRuleUnit
 */
enum QualificationRuleUnitEnum: string
{
    case Day = 'day';
    case Hour = 'hour';
    case Month = 'month';
    case Week = 'week';
}
