<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\SmartCampaign\ByNameJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'name',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'includeFlowSteps' => 'includeFlowSteps',
            'name' => 'name',
        ],
    ];

    public ?bool $includeFlowSteps;
    public string $name;

    public function __construct(string $name, bool|null|\SDKGenerator\Runtime\Omitted $includeFlowSteps = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($includeFlowSteps !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->includeFlowSteps = $includeFlowSteps;
        }
        $this->name = $name;
        $this->validateLevel('request');
    }
}
