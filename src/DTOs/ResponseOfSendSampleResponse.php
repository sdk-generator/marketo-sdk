<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfSendSampleResponseErrors, ResponseOfSendSampleResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfSendSampleResponse extends DTO
{
    public ResponseOfSendSampleResponseErrors $errors;

    public string $requestId;

    public ResponseOfSendSampleResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
