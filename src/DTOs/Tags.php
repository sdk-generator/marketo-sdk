<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Tags extends DTO
{
    #[Required]
    public string $tagType;

    #[Required]
    public string $tagValue;
}
