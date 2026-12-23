<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class UpdateFormFieldRequest extends DTO
{
    #[Format('int32')]
    public int $blankFields;

    public string $defaultValue;

    public string $fieldType;

    #[Format('int32')]
    public int $fieldWidth;

    public bool $formPrefill;

    public string $hintText;

    public bool $initiallyChecked;

    public string $instructions;

    public bool $isSensitive;

    public string $label;

    public bool $labelToRight;

    #[Format('int32')]
    public int $labelWidth;

    public string $maskInput;

    #[Format('int32')]
    public int $maxLength;

    public float $maxValue;

    public float $minValue;

    public bool $multiSelect;

    public bool $required;

    public string $validationMessage;

    public string $values;

    #[Format('int32')]
    public int $visibleLines;
}
