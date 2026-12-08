<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Identity\Oauth\Token;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'client_id',
        'client_secret',
        'grant_type',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'client_id' => 'client_id',
            'client_secret' => 'client_secret',
            'grant_type' => 'grant_type',
        ],
    ];

    public string $client_id;
    public string $client_secret;
    public \MarketoSDK\Enums\Identity\Oauth\Token\Get\Query\GrantTypeEnum $grant_type;

    public function __construct(string $client_id, string $client_secret, \MarketoSDK\Enums\Identity\Oauth\Token\Get\Query\GrantTypeEnum $grant_type)
    {
        $this->client_id = $client_id;
        $this->client_secret = $client_secret;
        $this->grant_type = $grant_type;
        $this->validateLevel('request');
    }
}
