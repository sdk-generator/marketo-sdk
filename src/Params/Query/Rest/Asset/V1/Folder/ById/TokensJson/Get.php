<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\Folder\ById\TokensJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'folderType' => 'folderType',
        ],
    ];

    public ?\MarketoSDK\Enums\Rest\Asset\V1\Folder\ById\TokensJson\Get\Query\FolderTypeEnum $folderType;

    public function __construct(\MarketoSDK\Enums\Rest\Asset\V1\Folder\ById\TokensJson\Get\Query\FolderTypeEnum|null|\SDKGenerator\Runtime\Omitted $folderType = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($folderType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->folderType = $folderType;
        }
        $this->validateLevel('request');
    }
}
