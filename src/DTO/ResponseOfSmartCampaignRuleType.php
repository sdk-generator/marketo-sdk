<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \MarketoSDK\Collections\{ResponseOfSmartCampaignRuleTypeErrors, ResponseOfSmartCampaignRuleTypeResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfSmartCampaignRuleType extends DTO
{
    public ResponseOfSmartCampaignRuleTypeErrors $errors;

    public string $requestId;

    public ResponseOfSmartCampaignRuleTypeResult $result;

    public bool $success;

    public Strings $warnings;
}
