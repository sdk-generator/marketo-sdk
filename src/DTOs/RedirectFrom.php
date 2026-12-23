<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\Type9;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RedirectFrom extends DTO
{
    #[Required]
    public Type9 $type;

    #[Required]
    public string $value;
}
