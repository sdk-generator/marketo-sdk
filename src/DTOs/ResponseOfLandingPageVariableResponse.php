<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfLandingPageVariableResponseErrors, ResponseOfLandingPageVariableResponseResult, Strings
};
use \SDKRuntime\Models\DTO;

final class ResponseOfLandingPageVariableResponse extends DTO
{
    public ResponseOfLandingPageVariableResponseErrors $errors;

    public string $requestId;

    public ResponseOfLandingPageVariableResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
