<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Error extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;
}
