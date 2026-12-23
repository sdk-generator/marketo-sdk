<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfSmartCampaignFlowStepTypeErrors, ResponseOfSmartCampaignFlowStepTypeResult, Strings
};
use \SDKRuntime\Models\DTO;

final class ResponseOfSmartCampaignFlowStepType extends DTO
{
    public ResponseOfSmartCampaignFlowStepTypeErrors $errors;

    public string $requestId;

    public ResponseOfSmartCampaignFlowStepTypeResult $result;

    public bool $success;

    public Strings $warnings;
}
