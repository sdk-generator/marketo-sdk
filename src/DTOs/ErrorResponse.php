<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ContentWaveErrorDTOArray;
use \SDKRuntime\Models\DTO;

final class ErrorResponse extends DTO
{
    public ContentWaveErrorDTOArray $errors;

    public string $requestId;

    public bool $success;
}
