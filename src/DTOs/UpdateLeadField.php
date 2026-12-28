<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdateLeadField extends DTO
{
    public string $description;

    public string $displayName;

    public bool $isHidden;

    public bool $isHtmlEncodingInEmail;

    public bool $isSensitive;
}
