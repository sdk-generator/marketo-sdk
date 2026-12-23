<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\LeadFieldStatusStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LeadFieldStatus extends DTO
{
    #[Required]
    public string $name;

    #[Required]
    public LeadFieldStatusStatus $status;
}
