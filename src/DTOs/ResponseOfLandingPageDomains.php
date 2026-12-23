<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfLandingPageDomainsErrors, ResponseOfLandingPageDomainsResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfLandingPageDomains extends DTO
{
    public ResponseOfLandingPageDomainsErrors $errors;

    public string $requestId;

    public ResponseOfLandingPageDomainsResult $result;

    public bool $success;

    public Strings $warnings;
}
