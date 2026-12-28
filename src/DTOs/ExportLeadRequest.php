<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ExportLeadRequest extends DTO
{
    public ColumnHeaderNames $columnHeaderNames;

    #[Required]
    public Strings $fields;

    #[Required]
    public ExportLeadFilter $filter;

    public string $format;
}
