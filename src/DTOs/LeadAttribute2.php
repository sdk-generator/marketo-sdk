<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{LeadAttribute2Fields, LeadAttribute2SearchableFields2};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LeadAttribute2 extends DTO
{
    #[Required]
    public LeadAttribute2Fields $fields;

    #[Required]
    public string $name;

    #[Required]
    public LeadAttribute2SearchableFields2 $searchableFields;
}
