<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\SmartCampaignsJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'earliestUpdatedAt' => 'earliestUpdatedAt',
            'folder' => 'folder',
            'isActive' => 'isActive',
            'latestUpdatedAt' => 'latestUpdatedAt',
            'maxReturn' => 'maxReturn',
            'offset' => 'offset',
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

    public ?string $earliestUpdatedAt;
    public ?string $folder;
    public ?bool $isActive;
    public ?string $latestUpdatedAt;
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

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $earliestUpdatedAt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $folder = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $isActive = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $latestUpdatedAt = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $maxReturn = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($earliestUpdatedAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->earliestUpdatedAt = $earliestUpdatedAt;
        }
        if ($folder !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->folder = $folder;
        }
        if ($isActive !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->isActive = $isActive;
        }
        if ($latestUpdatedAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->latestUpdatedAt = $latestUpdatedAt;
        }
        if ($maxReturn !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->maxReturn = $maxReturn;
        }
        if ($offset !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->offset = $offset;
        }
        $this->validateLevel('request');
    }
}
