<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V2\Emailtemplate\State\Transition;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'access_token',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public string $access_token;

    public function __construct(string $access_token)
    {
        $this->access_token = $access_token;
        $this->validateLevel('request');
    }
}
