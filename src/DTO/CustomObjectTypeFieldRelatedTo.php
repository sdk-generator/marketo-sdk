<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomObjectTypeFieldRelatedTo extends DTO
{
    #[Required]
    public string $field;

    #[Required]
    public string $name;
}
