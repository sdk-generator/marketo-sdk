<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\LeadAttribute2FieldsArray;
use \MarketoSDK\Collections\LeadAttribute2\SearchableFields;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LeadAttribute2 extends DTO
{
    #[Required]
    public LeadAttribute2FieldsArray $fields;

    #[Required]
    public string $name;

    #[Required]
    public SearchableFields $searchableFields;
}
