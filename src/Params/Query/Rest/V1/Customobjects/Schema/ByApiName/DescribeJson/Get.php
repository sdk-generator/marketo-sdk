<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\V1\Customobjects\Schema\ByApiName\DescribeJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?\MarketoSDK\Enums\StateEnum $state;

    public function __construct(\MarketoSDK\Enums\StateEnum|null|\SDKGenerator\Runtime\Omitted $state = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($state !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->state = $state;
        }
        $this->validateLevel('request');
    }
}
