<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\RedirectFromType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RedirectFrom extends DTO
{
    #[Required]
    public RedirectFromType $type;

    #[Required]
    public string $value;
}
