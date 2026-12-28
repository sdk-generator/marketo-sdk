<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ObjectLinkableObjectFieldArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ObjectLinkableObject extends DTO
{
    #[Required]
    public string $displayName;

    #[Required]
    public ObjectLinkableObjectFieldArray $fields;

    #[Required]
    public string $name;
}
