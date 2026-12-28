<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, SmartListRuleTypesArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfSmartListRuleType extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public SmartListRuleTypesArray $result;

    public bool $success;

    public Strings $warnings;
}
