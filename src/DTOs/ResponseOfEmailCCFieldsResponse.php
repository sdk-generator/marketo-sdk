<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{EmailCCFieldsArray, ErrorArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfEmailCCFieldsResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public EmailCCFieldsArray $result;

    public bool $success;

    public Strings $warnings;
}
