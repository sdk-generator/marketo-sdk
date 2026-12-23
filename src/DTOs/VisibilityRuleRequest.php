<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{Strings, VisibilityRuleRequestPickListValues};
use \MarketoSDK\Enums\VisibilityRuleRequestOperator;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VisibilityRuleRequest extends DTO
{
    public string $altLabel;

    #[Required]
    public VisibilityRuleRequestOperator $operator;

    public VisibilityRuleRequestPickListValues $pickListValues;

    #[Required]
    public string $subjectField;

    #[Required]
    public Strings $values;
}
