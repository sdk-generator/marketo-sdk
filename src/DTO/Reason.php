<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Reason extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;
}
