<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class TagRequest extends DTO
{
    public string $tagType;

    public string $tagValue;
}
