<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, SmartCampaignRulesArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfSmartCampaignRuleType extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public SmartCampaignRulesArray $result;

    public bool $success;

    public Strings $warnings;
}
