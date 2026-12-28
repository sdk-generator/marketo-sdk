<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PickListDTO extends DTO
{
    public bool $isDefault;

    public string $label;

    public bool $selected;

    public string $value;
}
