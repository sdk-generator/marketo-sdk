<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \MarketoSDK\Enums\Type8;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RedirectFrom extends DTO
{
    #[Required]
    public Type8 $type;

    #[Required]
    public string $value;
}
