<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, LpFormResponseArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfLpFormResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public LpFormResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
