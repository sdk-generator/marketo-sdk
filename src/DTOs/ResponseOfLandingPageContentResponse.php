<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, LandingPageContentResponseArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfLandingPageContentResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public LandingPageContentResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
