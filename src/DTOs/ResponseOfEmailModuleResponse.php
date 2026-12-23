<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfEmailModuleResponseErrors, ResponseOfEmailModuleResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfEmailModuleResponse extends DTO
{
    public ResponseOfEmailModuleResponseErrors $errors;

    public string $requestId;

    public ResponseOfEmailModuleResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
