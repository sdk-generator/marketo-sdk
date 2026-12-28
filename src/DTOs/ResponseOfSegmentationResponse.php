<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, SegmentationResponseArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfSegmentationResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public SegmentationResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
