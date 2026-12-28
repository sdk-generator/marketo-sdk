<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class EmailSettingsResponseDTO extends DTO
{
    public bool $disableOpenTracking;

    public bool $enableUrlTracking;

    public bool $isOperational;

    public bool $isTextOnly;

    public bool $isWebPageView;
}
