<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\CustomActivityTypeAttributes;
use \MarketoSDK\Enums\Status3;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class CustomActivityType extends DTO
{
    public string $apiName;

    public CustomActivityTypeAttributes $attributes;

    public string $createdAt;

    public string $description;

    public string $filterName;

    #[Format('int32')]
    public int $id;

    public string $name;

    public CustomActivityTypeAttribute $primaryAttribute;

    public Status3 $status;

    public string $triggerName;

    public string $updatedAt;
}
