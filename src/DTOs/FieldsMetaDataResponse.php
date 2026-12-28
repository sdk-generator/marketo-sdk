<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class FieldsMetaDataResponse extends DTO
{
    public string $dataType;

    public string $defaultValue;

    public string $description;

    public string $fieldMaskValues;

    #[Format('int32')]
    public int $fieldWidth;

    #[Required]
    public string $id;

    public bool $initiallyChecked;

    public bool $isLabelToRight;

    public bool $isMultiselect;

    public bool $isRequired;

    public bool $isSensitive;

    #[Format('int32')]
    public int $labelWidth;

    #[Format('int32')]
    public int $maxLength;

    public float $maximumNumber;

    public float $minimumNumber;

    public string $picklistValues;

    public string $placeholderText;

    public string $validationMessage;

    #[Format('int32')]
    public int $visibleRows;
}
