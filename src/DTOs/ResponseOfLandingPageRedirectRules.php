<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfLandingPageRedirectRulesErrors, ResponseOfLandingPageRedirectRulesResult, Strings
};
use \SDKRuntime\Models\DTO;

final class ResponseOfLandingPageRedirectRules extends DTO
{
    public ResponseOfLandingPageRedirectRulesErrors $errors;

    public string $requestId;

    public ResponseOfLandingPageRedirectRulesResult $result;

    public bool $success;

    public Strings $warnings;
}
