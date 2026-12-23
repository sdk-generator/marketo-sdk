<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ProgramMemberAttributeFields;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProgramMemberAttribute extends DTO
{
    #[Required]
    public ProgramMemberAttributeFields $fields;

    public string $name;
}
