<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\Email\ByNameJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'name',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'folder' => 'folder',
            'name' => 'name',
            'status' => 'status',
        ],
    ];

    public ?string $folder;
    public string $name;
    public ?\MarketoSDK\Enums\Rest\Asset\V1\Email\ByNameJson\Get\Query\QueryStatusEnum $status;

    public function __construct(string $name, string|null|\SDKGenerator\Runtime\Omitted $folder = \SDKGenerator\Runtime\Omitted::Value, \MarketoSDK\Enums\Rest\Asset\V1\Email\ByNameJson\Get\Query\QueryStatusEnum|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($folder !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->folder = $folder;
        }
        $this->name = $name;
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        $this->validateLevel('request');
    }
}
