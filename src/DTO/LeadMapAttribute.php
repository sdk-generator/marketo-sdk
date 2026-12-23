<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LeadMapAttribute extends DTO
{
    #[Required]
    public string $name;

    public bool $readOnly;
}
