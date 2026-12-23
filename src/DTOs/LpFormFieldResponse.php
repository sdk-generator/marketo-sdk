<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \stdClass;
use \MarketoSDK\Collections\Strings;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class LpFormFieldResponse extends DTO
{
    #[Format('int32')]
    public int $blankFields;

    #[Format('int32')]
    public int $columnNumber;

    public string $dataType;

    public string $defaultValue;

    public stdClass $fieldMetaData;

    #[Format('int32')]
    public int $fieldWidth;

    public Strings $fields;

    public bool $formPrefill;

    public string $hintText;

    public string $id;

    public string $instructions;

    public bool $isSensitive;

    public string $label;

    #[Format('int32')]
    public int $labelWidth;

    #[Format('int32')]
    public int $maxLength;

    public bool $required;

    #[Format('int32')]
    public int $rowNumber;

    public string $text;

    public stdClass $validationMessage;

    public FormFieldVisibilityRuleResponse $visibilityRules;
}
