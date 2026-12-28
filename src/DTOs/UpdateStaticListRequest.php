<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdateStaticListRequest extends DTO
{
    public string $description;

    public string $name;
}
