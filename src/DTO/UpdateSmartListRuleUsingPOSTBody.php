<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdateSmartListRuleUsingPOSTBody extends DTO
{
    #[Required]
    public string $attributeId;

    public string $operator;

    #[Required]
    public string $values;
}
