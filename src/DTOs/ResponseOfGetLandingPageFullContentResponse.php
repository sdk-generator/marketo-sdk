<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, GetLandingPageFullContentResponseArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfGetLandingPageFullContentResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public GetLandingPageFullContentResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
