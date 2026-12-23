<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateVariableRequest extends DTO
{
    public string $moduleId;

    public string $value;
}
