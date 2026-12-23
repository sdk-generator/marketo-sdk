<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \MarketoSDK\Collections\{ResponseOfTagResponseErrors, ResponseOfTagResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfTagResponse extends DTO
{
    public ResponseOfTagResponseErrors $errors;

    public string $requestId;

    public ResponseOfTagResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
