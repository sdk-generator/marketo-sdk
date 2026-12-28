<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{EmailContentResponseArray, ErrorArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfEmailContentResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public EmailContentResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
