<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{EmailTemplateContentResponseArray, ErrorArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfEmailTemplateContentResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public EmailTemplateContentResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
