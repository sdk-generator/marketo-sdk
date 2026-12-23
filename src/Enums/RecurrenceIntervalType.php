<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum RecurrenceIntervalType: string
{
    case Daily = 'Daily';
    case Monthly = 'Monthly';
    case Weekly = 'Weekly';
}
