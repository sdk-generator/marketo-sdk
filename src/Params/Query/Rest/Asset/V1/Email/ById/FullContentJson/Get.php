<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\Email\ById\FullContentJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'leadId' => 'leadId',
            'status' => 'status',
            'type' => 'type',
        ],
    ];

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
    public ?\MarketoSDK\Enums\Rest\Asset\V1\Email\ById\FullContentJson\Get\Query\QueryStatusEnum $status;
    public ?\MarketoSDK\Enums\Rest\Asset\V1\Email\ById\FullContentJson\Get\Query\QueryTypeEnum $type;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $leadId = \SDKGenerator\Runtime\Omitted::Value, \MarketoSDK\Enums\Rest\Asset\V1\Email\ById\FullContentJson\Get\Query\QueryStatusEnum|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value, \MarketoSDK\Enums\Rest\Asset\V1\Email\ById\FullContentJson\Get\Query\QueryTypeEnum|null|\SDKGenerator\Runtime\Omitted $type = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($leadId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->leadId = $leadId;
        }
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        if ($type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->type = $type;
        }
        $this->validateLevel('request');
    }
}
