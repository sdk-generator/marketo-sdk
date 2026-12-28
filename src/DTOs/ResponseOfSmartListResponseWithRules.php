<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, SmartListResponseWithRulesArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfSmartListResponseWithRules extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public SmartListResponseWithRulesArray $result;

    public bool $success;

    public Strings $warnings;
}
