<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, LandingPageVariableResponseArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfLandingPageVariableResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public LandingPageVariableResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
