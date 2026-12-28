<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum SmartCampaignResponseStatus: string
{
    case Active = 'Active';
    case Inactive = 'Inactive';
    case Invalid = 'Invalid';
    case NeverRun = 'Never Run';
    case RecurringRun = 'Recurring Run';
    case Requested = 'Requested';
    case SingleRun = 'Single Run';
}
