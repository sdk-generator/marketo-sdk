<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class LeadField extends DTO
{
    #[Required]
    public string $dataType;

    #[Required]
    public string $description;

    #[Required]
    public string $displayName;

    #[Required]
    public bool $isApiCreated;

    #[Required]
    public bool $isCustom;

    #[Required]
    public bool $isHidden;

    #[Required]
    public bool $isHtmlEncodingInEmail;

    #[Required]
    public bool $isSensitive;

    #[Format('int32')]
    public int $length;

    #[Required]
    public string $name;
}
