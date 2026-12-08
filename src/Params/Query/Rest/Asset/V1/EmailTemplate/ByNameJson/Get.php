<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\EmailTemplate\ByNameJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'name',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'name' => 'name',
            'status' => 'status',
        ],
    ];

    public string $name;
    public ?\MarketoSDK\Enums\Rest\Asset\V1\EmailTemplate\ByNameJson\Get\Query\QueryStatusEnum $status;

    public function __construct(string $name, \MarketoSDK\Enums\Rest\Asset\V1\EmailTemplate\ByNameJson\Get\Query\QueryStatusEnum|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->name = $name;
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        $this->validateLevel('request');
    }
}
