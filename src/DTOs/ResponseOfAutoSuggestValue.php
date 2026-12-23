<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfAutoSuggestValueErrors, ResponseOfAutoSuggestValueResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfAutoSuggestValue extends DTO
{
    public ResponseOfAutoSuggestValueErrors $errors;

    public string $requestId;

    public ResponseOfAutoSuggestValueResult $result;

    public bool $success;

    public Strings $warnings;
}
