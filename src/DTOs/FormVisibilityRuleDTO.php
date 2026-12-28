<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{PickListDTOArray, Strings};
use \SDKRuntime\Models\DTO;

final class FormVisibilityRuleDTO extends DTO
{
    public string $altLabel;

    public string $operator;

    public PickListDTOArray $picklistFilterValues;

    public string $subjectField;

    public Strings $values;
}
