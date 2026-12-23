<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfEmailCCFieldsResponseErrors, ResponseOfEmailCCFieldsResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfEmailCCFieldsResponse extends DTO
{
    public ResponseOfEmailCCFieldsResponseErrors $errors;

    public string $requestId;

    public ResponseOfEmailCCFieldsResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
