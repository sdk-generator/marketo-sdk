<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdateEmailFullContentRequest extends DTO
{
    #[Required]
    public string $content;
}
