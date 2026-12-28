<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EmailHeaderField extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public string $value;
}
