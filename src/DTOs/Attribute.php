<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Attribute extends DTO
{
    public string $apiName;

    #[Required]
    public string $name;

    #[Required]
    public stdClass $value;
}
