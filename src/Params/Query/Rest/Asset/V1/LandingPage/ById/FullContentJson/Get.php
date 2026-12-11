<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\LandingPage\ById\FullContentJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array VALIDATION = [
        'leadId' => [
            'format' => 'int32',
        ],
    ];

    public ?int $leadId {
        set {
            $this->assigning('leadId', $value);
            $this->leadId = $value;
        }
    }
    public ?string $segmentation;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $leadId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $segmentation = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($leadId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->leadId = $leadId;
        }
        if ($segmentation !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->segmentation = $segmentation;
        }
        $this->validateLevel('request');
    }
}
