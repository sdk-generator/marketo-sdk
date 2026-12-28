<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, SmartListResponseArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfSmartListResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public SmartListResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
