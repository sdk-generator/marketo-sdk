<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfSegmentsResponseErrors, ResponseOfSegmentsResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfSegmentsResponse extends DTO
{
    public ResponseOfSegmentsResponseErrors $errors;

    public string $requestId;

    public ResponseOfSegmentsResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
