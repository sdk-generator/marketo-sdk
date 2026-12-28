<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\CustomActivityTypeAttributeArray;
use \MarketoSDK\Enums\CustomActivityTypeStatus;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class CustomActivityType extends DTO
{
    public string $apiName;

    public CustomActivityTypeAttributeArray $attributes;

    public string $createdAt;

    public string $description;

    public string $filterName;

    #[Format('int32')]
    public int $id;

    public string $name;

    public CustomActivityTypeAttribute $primaryAttribute;

    public CustomActivityTypeStatus $status;

    public string $triggerName;

    public string $updatedAt;
}
