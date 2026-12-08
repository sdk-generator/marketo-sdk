<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\V1\Activities\External\Type\ByApiName\DescribeJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'draft' => 'draft',
        ],
    ];

    public ?bool $draft;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $draft = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($draft !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->draft = $draft;
        }
        $this->validateLevel('request');
    }
}
