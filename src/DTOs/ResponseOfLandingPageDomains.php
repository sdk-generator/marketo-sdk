<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, LandingPageDomainArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfLandingPageDomains extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public LandingPageDomainArray $result;

    public bool $success;

    public Strings $warnings;
}
