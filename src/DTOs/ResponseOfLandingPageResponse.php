<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, LandingPageResponseArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfLandingPageResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public LandingPageResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
