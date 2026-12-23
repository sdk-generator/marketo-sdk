<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfEmailContentResponseErrors, ResponseOfEmailContentResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfEmailContentResponse extends DTO
{
    public ResponseOfEmailContentResponseErrors $errors;

    public string $requestId;

    public ResponseOfEmailContentResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
