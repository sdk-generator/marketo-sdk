<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EmailVariableResponse extends DTO
{
    public string $moduleId;

    #[Required]
    public bool $moduleScope;

    #[Required]
    public string $name;

    #[Required]
    public string $value;
}
