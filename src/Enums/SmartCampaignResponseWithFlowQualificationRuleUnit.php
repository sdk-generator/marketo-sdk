<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum SmartCampaignResponseWithFlowQualificationRuleUnit: string
{
    case Day = 'day';
    case Hour = 'hour';
    case Month = 'month';
    case Week = 'week';
}
