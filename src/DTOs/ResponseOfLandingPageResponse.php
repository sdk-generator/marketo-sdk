<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfLandingPageResponseErrors, ResponseOfLandingPageResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfLandingPageResponse extends DTO
{
    public ResponseOfLandingPageResponseErrors $errors;

    public string $requestId;

    public ResponseOfLandingPageResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
