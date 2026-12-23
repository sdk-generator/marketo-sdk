<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class InputStreamContent extends DTO
{
    public string $contentType;

    public stdClass $inputStream;
}
