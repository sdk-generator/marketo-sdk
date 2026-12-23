<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfLpTemplateGetContentResponseErrors, ResponseOfLpTemplateGetContentResponseResult, Strings
};
use \SDKRuntime\Models\DTO;

final class ResponseOfLpTemplateGetContentResponse extends DTO
{
    public ResponseOfLpTemplateGetContentResponseErrors $errors;

    public string $requestId;

    public ResponseOfLpTemplateGetContentResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
