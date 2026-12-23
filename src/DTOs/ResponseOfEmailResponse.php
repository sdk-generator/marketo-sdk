<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfEmailResponseErrors, ResponseOfEmailResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfEmailResponse extends DTO
{
    public ResponseOfEmailResponseErrors $errors;

    public string $requestId;

    public ResponseOfEmailResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
