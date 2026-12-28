<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{LeadAttribute2Fields2Array, Strings};
use \MarketoSDK\Collections\ProgramMemberAttribute2\SearchableFields;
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
    public LeadAttribute2Fields2Array $fields;

    #[Required]
    public string $name;

    #[Required]
    public SearchableFields $searchableFields;

    #[Required]
    public string $updatedAt;
}
