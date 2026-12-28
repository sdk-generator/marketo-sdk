<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ColumnHeaderNames extends DTO
{
    #[Required]
    public string $name;

    #[Required]
    public string $value;
}
