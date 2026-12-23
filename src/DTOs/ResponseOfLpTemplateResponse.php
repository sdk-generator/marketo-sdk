<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfLpTemplateResponseErrors, ResponseOfLpTemplateResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfLpTemplateResponse extends DTO
{
    public ResponseOfLpTemplateResponseErrors $errors;

    public string $requestId;

    public ResponseOfLpTemplateResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
