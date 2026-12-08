<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\SmartCampaign\ById\UsedByJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'maxReturn' => 'maxReturn',
            'offset' => 'offset',
            'order' => 'order',
            'query' => 'query',
            'sortByColumn' => 'sortByColumn',
        ],
    ];

    protected const array VALIDATION = [
        'maxReturn' => [
            'format' => 'int32',
        ],
        'offset' => [
            'format' => 'int32',
        ],
    ];

    public ?int $maxReturn {
        set {
            $this->assigning('maxReturn', $value);
            $this->maxReturn = $value;
        }
    }
    public ?int $offset {
        set {
            $this->assigning('offset', $value);
            $this->offset = $value;
        }
    }
    public ?\MarketoSDK\Enums\Rest\Asset\V1\SmartCampaign\ById\UsedByJson\Get\Query\QueryOrderEnum $order;
    public ?string $query;
    public ?\MarketoSDK\Enums\Rest\Asset\V1\SmartCampaign\ById\UsedByJson\Get\Query\ByColumnEnum $sortByColumn;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $maxReturn = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value, \MarketoSDK\Enums\Rest\Asset\V1\SmartCampaign\ById\UsedByJson\Get\Query\QueryOrderEnum|null|\SDKGenerator\Runtime\Omitted $order = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $query = \SDKGenerator\Runtime\Omitted::Value, \MarketoSDK\Enums\Rest\Asset\V1\SmartCampaign\ById\UsedByJson\Get\Query\ByColumnEnum|null|\SDKGenerator\Runtime\Omitted $sortByColumn = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($maxReturn !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->maxReturn = $maxReturn;
        }
        if ($offset !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->offset = $offset;
        }
        if ($order !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->order = $order;
        }
        if ($query !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->query = $query;
        }
        if ($sortByColumn !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sortByColumn = $sortByColumn;
        }
        $this->validateLevel('request');
    }
}
