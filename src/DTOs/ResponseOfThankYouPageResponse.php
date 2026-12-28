<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, Strings, ThankYouPageResponseArray};
use \SDKRuntime\Models\DTO;

final class ResponseOfThankYouPageResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public ThankYouPageResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
