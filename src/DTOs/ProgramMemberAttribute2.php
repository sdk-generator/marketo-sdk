<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ProgramMemberAttribute2Fields, ProgramMemberAttribute2SearchableFields, Strings};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProgramMemberAttribute2 extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public Strings $dedupeFields;

    #[Required]
    public string $description;

    #[Required]
    public ProgramMemberAttribute2Fields $fields;

    #[Required]
    public string $name;

    #[Required]
    public ProgramMemberAttribute2SearchableFields $searchableFields;

    #[Required]
    public string $updatedAt;
}
