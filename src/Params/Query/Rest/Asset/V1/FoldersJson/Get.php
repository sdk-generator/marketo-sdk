<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\FoldersJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'maxDepth' => 'maxDepth',
            'maxReturn' => 'maxReturn',
            'offset' => 'offset',
            'root' => 'root',
            'workSpace' => 'workSpace',
        ],
    ];

    protected const array VALIDATION = [
        'maxDepth' => [
            'format' => 'int32',
        ],
        'maxReturn' => [
            'format' => 'int32',
        ],
        'offset' => [
            'format' => 'int32',
        ],
    ];

    public ?int $maxDepth {
        set {
            $this->assigning('maxDepth', $value);
            $this->maxDepth = $value;
        }
    }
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
    public ?string $root;
    public ?string $workSpace;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $maxDepth = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $maxReturn = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $root = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $workSpace = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($maxDepth !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->maxDepth = $maxDepth;
        }
        if ($maxReturn !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->maxReturn = $maxReturn;
        }
        if ($offset !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->offset = $offset;
        }
        if ($root !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->root = $root;
        }
        if ($workSpace !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->workSpace = $workSpace;
        }
        $this->validateLevel('request');
    }
}
