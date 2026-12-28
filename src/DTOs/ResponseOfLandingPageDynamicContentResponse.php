<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, LandingPageDynamicContentResponseArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfLandingPageDynamicContentResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public LandingPageDynamicContentResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
