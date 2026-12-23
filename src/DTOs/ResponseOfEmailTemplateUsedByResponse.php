<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfEmailTemplateUsedByResponseErrors, ResponseOfEmailTemplateUsedByResponseResult, Strings
};
use \SDKRuntime\Models\DTO;

final class ResponseOfEmailTemplateUsedByResponse extends DTO
{
    public ResponseOfEmailTemplateUsedByResponseErrors $errors;

    public string $requestId;

    public ResponseOfEmailTemplateUsedByResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
