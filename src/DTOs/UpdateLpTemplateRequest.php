<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdateLpTemplateRequest extends DTO
{
    public string $description;

    public bool $enableMunchkin;

    public string $name;
}
