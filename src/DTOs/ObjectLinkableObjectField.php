<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ObjectLinkableObjectField extends DTO
{
    #[Required]
    public string $dataType;

    #[Required]
    public string $displayName;

    #[Required]
    public string $name;
}
