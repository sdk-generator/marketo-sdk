<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfLandingPageContentResponseErrors, ResponseOfLandingPageContentResponseResult, Strings
};
use \SDKRuntime\Models\DTO;

final class ResponseOfLandingPageContentResponse extends DTO
{
    public ResponseOfLandingPageContentResponseErrors $errors;

    public string $requestId;

    public ResponseOfLandingPageContentResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
