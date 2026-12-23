<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class EmailSettingsDTO extends DTO
{
    public string $brandedDomain;

    public string $dedicatedIp;

    public bool $enableUrlTracking;

    public bool $isOperational;

    public bool $isTextOnly;

    public bool $isWebPageView;
}
