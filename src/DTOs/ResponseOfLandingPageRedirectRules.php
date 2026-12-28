<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, LandingPageRedirectRuleArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfLandingPageRedirectRules extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public LandingPageRedirectRuleArray $result;

    public bool $success;

    public Strings $warnings;
}
