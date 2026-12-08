<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\V1\Customobjects\Schema\ByApiName\DescribeJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'state' => 'state',
        ],
    ];

    public ?\MarketoSDK\Enums\Rest\V1\Customobjects\Schema\ByApiName\DescribeJson\Get\Query\QueryStateEnum $state;

    public function __construct(\MarketoSDK\Enums\Rest\V1\Customobjects\Schema\ByApiName\DescribeJson\Get\Query\QueryStateEnum|null|\SDKGenerator\Runtime\Omitted $state = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($state !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->state = $state;
        }
        $this->validateLevel('request');
    }
}
