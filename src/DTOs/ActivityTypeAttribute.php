<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ActivityTypeAttribute extends DTO
{
    public string $apiName;

    #[Required]
    public string $dataType;

    #[Required]
    public string $name;
}
