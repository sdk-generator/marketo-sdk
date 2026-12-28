<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{EmailVariableResponseArray, ErrorArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfEmailVariableResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public EmailVariableResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
