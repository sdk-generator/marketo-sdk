<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{EmailResponseArray, ErrorArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfEmailResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public EmailResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
