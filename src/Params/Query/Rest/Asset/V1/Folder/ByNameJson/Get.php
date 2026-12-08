<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\Folder\ByNameJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'name',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'name' => 'name',
            'root' => 'root',
            'type' => 'type',
            'workSpace' => 'workSpace',
        ],
    ];

    public string $name;
    public ?string $root;
    public ?string $type;
    public ?string $workSpace;

    public function __construct(string $name, string|null|\SDKGenerator\Runtime\Omitted $root = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $type = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $workSpace = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->name = $name;
        if ($root !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->root = $root;
        }
        if ($type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->type = $type;
        }
        if ($workSpace !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->workSpace = $workSpace;
        }
        $this->validateLevel('request');
    }
}
