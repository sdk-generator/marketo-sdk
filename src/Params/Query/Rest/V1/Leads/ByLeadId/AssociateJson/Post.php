<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\V1\Leads\ByLeadId\AssociateJson;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'cookie',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'cookie' => 'cookie',
        ],
    ];

    public string $cookie;

    public function __construct(string $cookie)
    {
        $this->cookie = $cookie;
        $this->validateLevel('request');
    }
}
