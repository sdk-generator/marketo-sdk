<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfFileResponseErrors, ResponseOfFileResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfFileResponse extends DTO
{
    public ResponseOfFileResponseErrors $errors;

    public string $requestId;

    public ResponseOfFileResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
