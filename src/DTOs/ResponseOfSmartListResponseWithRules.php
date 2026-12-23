<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfSmartListResponseWithRulesErrors, ResponseOfSmartListResponseWithRulesResult, Strings
};
use \SDKRuntime\Models\DTO;

final class ResponseOfSmartListResponseWithRules extends DTO
{
    public ResponseOfSmartListResponseWithRulesErrors $errors;

    public string $requestId;

    public ResponseOfSmartListResponseWithRulesResult $result;

    public bool $success;

    public Strings $warnings;
}
