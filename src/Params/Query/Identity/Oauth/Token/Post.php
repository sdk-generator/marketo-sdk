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

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public string $client_id;
    public string $client_secret;
    public \MarketoSDK\Enums\GrantTypeEnum $grant_type;

    public function __construct(string $client_id, string $client_secret, \MarketoSDK\Enums\GrantTypeEnum $grant_type)
    {
        $this->client_id = $client_id;
        $this->client_secret = $client_secret;
        $this->grant_type = $grant_type;
        $this->validateLevel('request');
    }
}
