<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\Type10;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RedirectTo extends DTO
{
    #[Required]
    public Type10 $type;

    #[Required]
    public string $value;
}
