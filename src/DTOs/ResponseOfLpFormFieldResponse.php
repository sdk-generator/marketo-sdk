<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, LpFormFieldResponseArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfLpFormFieldResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public LpFormFieldResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
