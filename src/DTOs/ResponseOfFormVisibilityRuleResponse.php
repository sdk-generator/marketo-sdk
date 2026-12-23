<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfFormVisibilityRuleResponseErrors, ResponseOfFormVisibilityRuleResponseResult, Strings
};
use \SDKRuntime\Models\DTO;

final class ResponseOfFormVisibilityRuleResponse extends DTO
{
    public ResponseOfFormVisibilityRuleResponseErrors $errors;

    public string $requestId;

    public ResponseOfFormVisibilityRuleResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
