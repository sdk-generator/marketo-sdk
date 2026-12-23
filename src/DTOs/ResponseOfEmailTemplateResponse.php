<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfEmailTemplateResponseErrors, ResponseOfEmailTemplateResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfEmailTemplateResponse extends DTO
{
    public ResponseOfEmailTemplateResponseErrors $errors;

    public string $requestId;

    public ResponseOfEmailTemplateResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
