<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\Folder\ById\TokensJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?\MarketoSDK\Enums\FolderType\TokenRequestEnum $folderType;

    public function __construct(\MarketoSDK\Enums\FolderType\TokenRequestEnum|null|\SDKGenerator\Runtime\Omitted $folderType = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($folderType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->folderType = $folderType;
        }
        $this->validateLevel('request');
    }
}
