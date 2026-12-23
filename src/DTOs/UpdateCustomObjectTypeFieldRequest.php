<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdateCustomObjectTypeFieldRequest extends DTO
{
    public string $dataType;

    public string $description;

    public string $displayName;

    public bool $isDedupeField;

    public string $name;

    public CustomObjectTypeFieldRelatedTo $relatedTo;
}
