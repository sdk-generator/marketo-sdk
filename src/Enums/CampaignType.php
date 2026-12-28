<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum CampaignType: string
{
    case Batch = 'batch';
    case Trigger = 'trigger';
}
