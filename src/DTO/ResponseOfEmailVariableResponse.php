<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \MarketoSDK\Collections\{ResponseOfEmailVariableResponseErrors, ResponseOfEmailVariableResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfEmailVariableResponse extends DTO
{
    public ResponseOfEmailVariableResponseErrors $errors;

    public string $requestId;

    public ResponseOfEmailVariableResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
