<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\DataType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateLeadField extends DTO
{
    #[Required]
    public DataType $dataType;

    public string $description;

    #[Required]
    public string $displayName;

    public bool $isHidden;

    public bool $isHtmlEncodingInEmail;

    public bool $isSensitive;

    #[Required]
    public string $name;
}
