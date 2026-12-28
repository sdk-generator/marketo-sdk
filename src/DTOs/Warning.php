<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class Warning extends DTO
{
    #[Required, Format('int32')]
    public int $code;

    #[Required]
    public string $message;
}
