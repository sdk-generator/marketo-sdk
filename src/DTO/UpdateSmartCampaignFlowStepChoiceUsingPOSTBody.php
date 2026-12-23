<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateSmartCampaignFlowStepChoiceUsingPOSTBody extends DTO
{
    public string $attributes;

    public string $conditionTypeId;

    public string $conditionValues;

    public string $operator;
}
