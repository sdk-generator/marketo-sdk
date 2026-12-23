<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfLpFormResponseErrors, ResponseOfLpFormResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfLpFormResponse extends DTO
{
    public ResponseOfLpFormResponseErrors $errors;

    public string $requestId;

    public ResponseOfLpFormResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
