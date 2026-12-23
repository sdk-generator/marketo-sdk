<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\Status6;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LeadFieldStatus extends DTO
{
    #[Required]
    public string $name;

    #[Required]
    public Status6 $status;
}
