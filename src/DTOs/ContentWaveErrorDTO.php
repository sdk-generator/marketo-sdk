<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\DTOs\ContentWaveErrorDTO\ErrorPosition;
use \SDKRuntime\Models\DTO;

final class ContentWaveErrorDTO extends DTO
{
    public string $code;

    public string $dynamicMessage;

    public string $errorMessage;

    public ErrorPosition $errorPosition;

    public string $key;

    public string $message;

    public string $source;

    public string $type;
}
