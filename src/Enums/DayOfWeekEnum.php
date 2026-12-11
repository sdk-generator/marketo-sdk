<?php

declare(strict_types=1);

namespace MarketoSDK\Enums;

/**
 * Day of the week to recur. May only be set if dayOfMonth is not set, and weekOfMonth is set
 *
 * Used by:
 * - Recurrence.DayOfWeek
 */
enum DayOfWeekEnum: string
{
    case Friday = 'Friday';
    case Monday = 'Monday';
    case Saturday = 'Saturday';
    case Sunday = 'Sunday';
    case Thursday = 'Thursday';
    case Tuesday = 'Tuesday';
    case Wednesday = 'Wednesday';
}
