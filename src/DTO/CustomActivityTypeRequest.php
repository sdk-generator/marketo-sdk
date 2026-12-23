<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomActivityTypeRequest extends DTO
{
    #[Required]
    public string $apiName;

    public string $description;

    #[Required]
    public string $filterName;

    #[Required]
    public string $name;

    #[Required]
    public CustomActivityTypeAttribute $primaryAttribute;

    #[Required]
    public string $triggerName;
}
