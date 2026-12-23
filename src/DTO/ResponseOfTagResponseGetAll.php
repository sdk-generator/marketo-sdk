<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \MarketoSDK\Collections\{ResponseOfTagResponseGetAllErrors, ResponseOfTagResponseGetAllResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfTagResponseGetAll extends DTO
{
    public ResponseOfTagResponseGetAllErrors $errors;

    public string $requestId;

    public ResponseOfTagResponseGetAllResult $result;

    public bool $success;

    public Strings $warnings;
}
