<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{EmailModuleResponseArray, ErrorArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfEmailModuleResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public EmailModuleResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
