<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \SDKRuntime\Models\DTO;

final class DateRange extends DTO
{
    public string $endAt;

    public string $startAt;
}
