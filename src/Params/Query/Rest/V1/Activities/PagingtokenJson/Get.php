<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\V1\Activities\PagingtokenJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'sinceDatetime',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'sinceDatetime' => 'sinceDatetime',
        ],
    ];

    public string $sinceDatetime;

    public function __construct(string $sinceDatetime)
    {
        $this->sinceDatetime = $sinceDatetime;
        $this->validateLevel('request');
    }
}
