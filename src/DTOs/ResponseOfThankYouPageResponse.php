<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfThankYouPageResponseErrors, ResponseOfThankYouPageResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfThankYouPageResponse extends DTO
{
    public ResponseOfThankYouPageResponseErrors $errors;

    public string $requestId;

    public ResponseOfThankYouPageResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
