<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{EmailDynamicContentResponseArray, ErrorArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfEmailDynamicContentResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public EmailDynamicContentResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
