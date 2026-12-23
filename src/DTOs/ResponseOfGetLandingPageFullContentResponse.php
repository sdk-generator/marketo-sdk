<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfGetLandingPageFullContentResponseErrors, ResponseOfGetLandingPageFullContentResponseResult, Strings
};
use \SDKRuntime\Models\DTO;

final class ResponseOfGetLandingPageFullContentResponse extends DTO
{
    public ResponseOfGetLandingPageFullContentResponseErrors $errors;

    public string $requestId;

    public ResponseOfGetLandingPageFullContentResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
