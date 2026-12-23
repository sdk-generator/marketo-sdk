<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum SmartCampaignResponseWithFlowQualificationRuleType: string
{
    case Any = 'any';
    case Interval = 'interval';
    case Once = 'once';
}
