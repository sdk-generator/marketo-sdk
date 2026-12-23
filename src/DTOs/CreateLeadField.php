<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\CreateLeadFieldDataType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateLeadField extends DTO
{
    #[Required]
    public CreateLeadFieldDataType $dataType;

    public string $description;

    #[Required]
    public string $displayName;

    public bool $isHidden;

    public bool $isHtmlEncodingInEmail;

    public bool $isSensitive;

    #[Required]
    public string $name;
}
