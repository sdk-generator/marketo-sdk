<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\Channel\ByNameJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'Name',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'Name' => 'Name',
        ],
    ];

    public string $Name;

    public function __construct(string $Name)
    {
        $this->Name = $Name;
        $this->validateLevel('request');
    }
}
