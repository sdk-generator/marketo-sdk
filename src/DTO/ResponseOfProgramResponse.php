<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \MarketoSDK\Collections\{ResponseOfProgramResponseErrors, ResponseOfProgramResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfProgramResponse extends DTO
{
    public ResponseOfProgramResponseErrors $errors;

    public string $requestId;

    public ResponseOfProgramResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
