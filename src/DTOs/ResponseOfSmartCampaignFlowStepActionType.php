<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, SmartCampaignFlowStepsArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfSmartCampaignFlowStepActionType extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public SmartCampaignFlowStepsArray $result;

    public bool $success;

    public Strings $warnings;
}
