<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, Strings};
use \MarketoSDK\Collections\ResponseOfAutoSuggestValue\Result;
use \SDKRuntime\Models\DTO;

final class ResponseOfAutoSuggestValue extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public Result $result;

    public bool $success;

    public Strings $warnings;
}
