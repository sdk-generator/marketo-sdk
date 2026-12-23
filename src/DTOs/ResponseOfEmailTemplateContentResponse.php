<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfEmailTemplateContentResponseErrors, ResponseOfEmailTemplateContentResponseResult, Strings
};
use \SDKRuntime\Models\DTO;

final class ResponseOfEmailTemplateContentResponse extends DTO
{
    public ResponseOfEmailTemplateContentResponseErrors $errors;

    public string $requestId;

    public ResponseOfEmailTemplateContentResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
