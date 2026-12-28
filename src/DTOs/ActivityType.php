<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ActivityTypeAttributeArray;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ActivityType extends DTO
{
    public string $apiName;

    #[Required]
    public ActivityTypeAttributeArray $attributes;

    public string $description;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public string $name;

    #[Required]
    public ActivityTypeAttribute $primaryAttribute;
}
