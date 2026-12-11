<?php

declare(strict_types=1);

namespace MarketoSDK\Enums;

/**
 * Recurrence interval. Not required to create a smart campaign that has no recurrence
 *
 * Used by:
 * - Recurrence.IntervalType
 */
enum IntervalTypeEnum: string
{
    case Daily = 'Daily';
    case Monthly = 'Monthly';
    case Weekly = 'Weekly';
}
