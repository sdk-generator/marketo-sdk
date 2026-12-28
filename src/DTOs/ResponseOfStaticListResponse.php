<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, StaticListResponseArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfStaticListResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public StaticListResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
