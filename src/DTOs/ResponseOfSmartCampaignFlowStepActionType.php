<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfSmartCampaignFlowStepActionTypeErrors, ResponseOfSmartCampaignFlowStepActionTypeResult, Strings
};
use \SDKRuntime\Models\DTO;

final class ResponseOfSmartCampaignFlowStepActionType extends DTO
{
    public ResponseOfSmartCampaignFlowStepActionTypeErrors $errors;

    public string $requestId;

    public ResponseOfSmartCampaignFlowStepActionTypeResult $result;

    public bool $success;

    public Strings $warnings;
}
