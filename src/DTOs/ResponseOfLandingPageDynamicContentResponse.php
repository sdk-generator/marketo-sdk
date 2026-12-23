<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfLandingPageDynamicContentResponseErrors, ResponseOfLandingPageDynamicContentResponseResult, Strings
};
use \SDKRuntime\Models\DTO;

final class ResponseOfLandingPageDynamicContentResponse extends DTO
{
    public ResponseOfLandingPageDynamicContentResponseErrors $errors;

    public string $requestId;

    public ResponseOfLandingPageDynamicContentResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
