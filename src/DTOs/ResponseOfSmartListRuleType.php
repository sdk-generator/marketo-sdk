<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfSmartListRuleTypeErrors, ResponseOfSmartListRuleTypeResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfSmartListRuleType extends DTO
{
    public ResponseOfSmartListRuleTypeErrors $errors;

    public string $requestId;

    public ResponseOfSmartListRuleTypeResult $result;

    public bool $success;

    public Strings $warnings;
}
