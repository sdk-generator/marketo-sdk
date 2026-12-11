<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\V1\Activities\External\Type\ByApiName\DescribeJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?bool $draft;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $draft = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($draft !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->draft = $draft;
        }
        $this->validateLevel('request');
    }
}
