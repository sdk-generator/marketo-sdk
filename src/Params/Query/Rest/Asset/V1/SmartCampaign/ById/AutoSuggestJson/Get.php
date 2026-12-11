<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\SmartCampaign\ById\AutoSuggestJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'optionTypeId',
        'ruleTypeId',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public string $optionTypeId;
    public ?string $primaryAttributeValue;
    public string $ruleTypeId;

    public function __construct(string $optionTypeId, string $ruleTypeId, string|null|\SDKGenerator\Runtime\Omitted $primaryAttributeValue = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->optionTypeId = $optionTypeId;
        if ($primaryAttributeValue !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->primaryAttributeValue = $primaryAttributeValue;
        }
        $this->ruleTypeId = $ruleTypeId;
        $this->validateLevel('request');
    }
}
