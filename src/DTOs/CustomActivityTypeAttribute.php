<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\CustomActivityTypeAttributeDataType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomActivityTypeAttribute extends DTO
{
    #[Required]
    public string $apiName;

    public CustomActivityTypeAttributeDataType $dataType;

    public string $description;

    public bool $isPrimary;

    #[Required]
    public string $name;
}
