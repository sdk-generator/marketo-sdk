<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\Folder\IdJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'type' => 'type',
        ],
    ];

    public \MarketoSDK\Enums\Rest\Asset\V1\Folder\IdJson\Get\Query\QueryTypeEnum $type;

    public function __construct(\MarketoSDK\Enums\Rest\Asset\V1\Folder\IdJson\Get\Query\QueryTypeEnum $type)
    {
        $this->type = $type;
        $this->validateLevel('request');
    }
}
