<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\Folder\ById\ContentJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'maxReturn' => 'maxReturn',
            'offset' => 'offset',
            'type' => 'type',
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
    public \MarketoSDK\Enums\Rest\Asset\V1\Folder\ById\ContentJson\Get\Query\QueryTypeEnum $type;

    public function __construct(\MarketoSDK\Enums\Rest\Asset\V1\Folder\ById\ContentJson\Get\Query\QueryTypeEnum $type, int|null|\SDKGenerator\Runtime\Omitted $maxReturn = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($maxReturn !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->maxReturn = $maxReturn;
        }
        if ($offset !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->offset = $offset;
        }
        $this->type = $type;
        $this->validateLevel('request');
    }
}
