<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs\Rest\Asset\V1\SmartCampaign\ById\Flow\ByStepId\Choice\ChoiceIdJson;

use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public string $attributes;

    public string $conditionTypeId;

    public string $conditionValues;

    public string $operator;
}
