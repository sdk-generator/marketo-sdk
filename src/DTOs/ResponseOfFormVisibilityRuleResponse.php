<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, FormVisibilityRuleResponseArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfFormVisibilityRuleResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public FormVisibilityRuleResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
