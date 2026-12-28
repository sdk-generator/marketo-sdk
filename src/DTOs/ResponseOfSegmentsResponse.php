<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, SegmentsResponseArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfSegmentsResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public SegmentsResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
