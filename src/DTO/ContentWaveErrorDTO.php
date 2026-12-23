<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ContentWaveErrorDTO extends DTO
{
    public string $code;

    public string $dynamicMessage;

    public string $errorMessage;

    public ContentWaveErrorDTOErrorPosition $errorPosition;

    public string $key;

    public string $message;

    public string $source;

    public string $type;
}
