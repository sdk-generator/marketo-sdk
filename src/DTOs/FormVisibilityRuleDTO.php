<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{FormVisibilityRuleDTOPicklistFilterValues, Strings};
use \SDKRuntime\Models\DTO;

final class FormVisibilityRuleDTO extends DTO
{
    public string $altLabel;

    public string $operator;

    public FormVisibilityRuleDTOPicklistFilterValues $picklistFilterValues;

    public string $subjectField;

    public Strings $values;
}
