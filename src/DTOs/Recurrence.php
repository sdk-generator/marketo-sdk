<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\Strings;
use \MarketoSDK\Enums\{RecurrenceDayOfWeek, RecurrenceIntervalType};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class Recurrence extends DTO
{
    #[Required, Format('int32')]
    public int $dayOfMonth;

    #[Required]
    public RecurrenceDayOfWeek $dayOfWeek;

    #[Required]
    public string $endAt;

    #[Required, Format('int32')]
    public int $interval;

    #[Required]
    public RecurrenceIntervalType $intervalType;

    #[Required]
    public string $startAt;

    #[Required, Format('int32')]
    public int $weekOfMonth;

    #[Required]
    public Strings $weekdayMask;

    #[Required]
    public bool $weekdayOnly;
}
