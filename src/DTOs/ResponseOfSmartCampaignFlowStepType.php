<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, SmartCampaignFlowStepTypesArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfSmartCampaignFlowStepType extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public SmartCampaignFlowStepTypesArray $result;

    public bool $success;

    public Strings $warnings;
}
