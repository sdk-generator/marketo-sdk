<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum SmartCampaignResponseWithFlowType: string
{
    case Batch = 'batch';
    case DefaultModel = 'default';
    case Trigger = 'trigger';
}
