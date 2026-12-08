<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\LandingPageTemplatesJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'folder' => 'folder',
            'maxReturn' => 'maxReturn',
            'offset' => 'offset',
            'status' => 'status',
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

    public ?string $folder;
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
    public ?\MarketoSDK\Enums\Rest\Asset\V1\LandingPageTemplatesJson\Get\Query\QueryStatusEnum $status;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $folder = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $maxReturn = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value, \MarketoSDK\Enums\Rest\Asset\V1\LandingPageTemplatesJson\Get\Query\QueryStatusEnum|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($folder !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->folder = $folder;
        }
        if ($maxReturn !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->maxReturn = $maxReturn;
        }
        if ($offset !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->offset = $offset;
        }
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        $this->validateLevel('request');
    }
}
