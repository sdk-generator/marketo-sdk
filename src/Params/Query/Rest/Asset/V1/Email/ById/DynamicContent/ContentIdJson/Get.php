<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\Email\ById\DynamicContent\ContentIdJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'status' => 'status',
        ],
    ];

    public ?\MarketoSDK\Enums\Rest\Asset\V1\Email\ById\DynamicContent\ContentIdJson\Get\Query\QueryStatusEnum $status;

    public function __construct(\MarketoSDK\Enums\Rest\Asset\V1\Email\ById\DynamicContent\ContentIdJson\Get\Query\QueryStatusEnum|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        $this->validateLevel('request');
    }
}
