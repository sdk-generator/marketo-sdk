<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{EmailTemplateResponseArray, ErrorArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfEmailTemplateResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public EmailTemplateResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
