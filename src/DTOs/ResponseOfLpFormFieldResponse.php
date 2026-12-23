<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfLpFormFieldResponseErrors, ResponseOfLpFormFieldResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfLpFormFieldResponse extends DTO
{
    public ResponseOfLpFormFieldResponseErrors $errors;

    public string $requestId;

    public ResponseOfLpFormFieldResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
