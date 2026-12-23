<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EmailCCFields extends DTO
{
    #[Required]
    public string $apiName;

    #[Required]
    public string $attributeId;

    #[Required]
    public string $displayName;

    #[Required]
    public string $objectName;
}
