<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfStaticListResponseErrors, ResponseOfStaticListResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfStaticListResponse extends DTO
{
    public ResponseOfStaticListResponseErrors $errors;

    public string $requestId;

    public ResponseOfStaticListResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
