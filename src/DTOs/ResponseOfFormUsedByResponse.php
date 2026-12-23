<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfFormUsedByResponseErrors, ResponseOfFormUsedByResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfFormUsedByResponse extends DTO
{
    public ResponseOfFormUsedByResponseErrors $errors;

    public string $requestId;

    public ResponseOfFormUsedByResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
