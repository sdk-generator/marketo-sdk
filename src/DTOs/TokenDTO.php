<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class TokenDTO extends DTO
{
    public string $computedUrl;

    public string $name;

    public string $type;

    public string $value;
}
