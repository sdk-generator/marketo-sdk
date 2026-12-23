<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\RedirectToType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RedirectTo extends DTO
{
    #[Required]
    public RedirectToType $type;

    #[Required]
    public string $value;
}
