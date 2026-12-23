<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfIdResponseErrors, ResponseOfIdResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfIdResponse extends DTO
{
    public ResponseOfIdResponseErrors $errors;

    public string $requestId;

    public ResponseOfIdResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
