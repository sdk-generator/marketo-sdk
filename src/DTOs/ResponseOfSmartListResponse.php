<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfSmartListResponseErrors, ResponseOfSmartListResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfSmartListResponse extends DTO
{
    public ResponseOfSmartListResponseErrors $errors;

    public string $requestId;

    public ResponseOfSmartListResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
