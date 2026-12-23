<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TagResponse extends DTO
{
    public string $allowableValues;

    #[Required]
    public string $applicableProgramTypes;

    #[Required]
    public bool $required;

    #[Required]
    public string $tagType;
}
