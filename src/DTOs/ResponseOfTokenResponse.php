<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfTokenResponseErrors, ResponseOfTokenResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfTokenResponse extends DTO
{
    public ResponseOfTokenResponseErrors $errors;

    public string $requestId;

    public ResponseOfTokenResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
