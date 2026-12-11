<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\Folder\IdJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public \MarketoSDK\Enums\FolderType\TokenRequestEnum $type;

    public function __construct(\MarketoSDK\Enums\FolderType\TokenRequestEnum $type)
    {
        $this->type = $type;
        $this->validateLevel('request');
    }
}
