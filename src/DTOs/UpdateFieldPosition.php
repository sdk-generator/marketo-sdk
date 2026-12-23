<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\UpdateFieldPositionFieldList;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class UpdateFieldPosition extends DTO
{
    #[Required, Format('int32')]
    public int $columnNumber;

    public UpdateFieldPositionFieldList $fieldList;

    #[Required]
    public string $fieldName;

    #[Required, Format('int32')]
    public int $rowNumber;
}
