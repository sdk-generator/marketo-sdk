<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfobjectErrors, ResponseOfobjectResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfobject extends DTO
{
    public ResponseOfobjectErrors $errors;

    public string $requestId;

    public ResponseOfobjectResult $result;

    public bool $success;

    public Strings $warnings;
}
