<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum SmartCampaignResponseType: string
{
    case Batch = 'batch';
    case DefaultModel = 'default';
    case Trigger = 'trigger';
}
