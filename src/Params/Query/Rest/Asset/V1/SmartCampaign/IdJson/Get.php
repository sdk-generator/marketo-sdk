<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\SmartCampaign\IdJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'includeFlowSteps' => 'includeFlowSteps',
        ],
    ];

    public ?bool $includeFlowSteps;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $includeFlowSteps = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($includeFlowSteps !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->includeFlowSteps = $includeFlowSteps;
        }
        $this->validateLevel('request');
    }
}
