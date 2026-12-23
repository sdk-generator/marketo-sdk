<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfSegmentationResponseErrors, ResponseOfSegmentationResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfSegmentationResponse extends DTO
{
    public ResponseOfSegmentationResponseErrors $errors;

    public string $requestId;

    public ResponseOfSegmentationResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
