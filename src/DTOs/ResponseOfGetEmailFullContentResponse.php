<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, GetEmailFullContentResponseArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfGetEmailFullContentResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public GetEmailFullContentResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
