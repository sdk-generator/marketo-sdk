<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\LeadAttribute2FieldsArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProgramMemberAttribute extends DTO
{
    #[Required]
    public LeadAttribute2FieldsArray $fields;

    public string $name;
}
