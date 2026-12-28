<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AddCustomObjectTypeField extends DTO
{
    #[Required]
    public string $dataType;

    public string $description;

    #[Required]
    public string $displayName;

    public bool $isDedupeField;

    #[Required]
    public string $name;

    public CustomObjectTypeFieldRelatedTo $relatedTo;
}
