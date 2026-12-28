<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class InputStreamRangeContent extends DTO
{
    public string $contentType;

    public FileRange $fileRange;

    public stdClass $inputStream;

    public int $length;
}
