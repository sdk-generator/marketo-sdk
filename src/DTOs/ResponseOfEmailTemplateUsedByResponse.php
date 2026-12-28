<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{EmailTemplateUsedByResponseArray, ErrorArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfEmailTemplateUsedByResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public EmailTemplateUsedByResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
