<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RelatedObject extends DTO
{
    #[Required]
    public string $field;

    #[Required]
    public string $name;
}
