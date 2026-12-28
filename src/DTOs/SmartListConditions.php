<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class SmartListConditions extends DTO
{
    #[Format('int32')]
    public int $activityAttributeId;

    public string $activityAttributeName;

    public int $attributeId;

    public string $attributeName;

    public string $errorMessage;

    public bool $isError;

    public bool $isPrimary;

    public string $operator;

    #[Required]
    public Strings $values;
}
