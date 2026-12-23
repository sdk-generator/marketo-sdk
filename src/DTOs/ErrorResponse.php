<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ErrorResponseErrors;
use \SDKRuntime\Models\DTO;

final class ErrorResponse extends DTO
{
    public ErrorResponseErrors $errors;

    public string $requestId;

    public bool $success;
}
