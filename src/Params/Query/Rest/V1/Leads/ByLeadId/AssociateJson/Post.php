<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\V1\Leads\ByLeadId\AssociateJson;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'cookie',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public string $cookie;

    public function __construct(string $cookie)
    {
        $this->cookie = $cookie;
        $this->validateLevel('request');
    }
}
