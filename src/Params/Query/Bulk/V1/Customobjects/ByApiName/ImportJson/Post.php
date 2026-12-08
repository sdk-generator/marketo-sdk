<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Bulk\V1\Customobjects\ByApiName\ImportJson;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'format',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'format' => 'format',
        ],
    ];

    public \MarketoSDK\Enums\Bulk\V1\Customobjects\ByApiName\ImportJson\Post\Query\QueryFormatEnum $format;

    public function __construct(\MarketoSDK\Enums\Bulk\V1\Customobjects\ByApiName\ImportJson\Post\Query\QueryFormatEnum $format)
    {
        $this->format = $format;
        $this->validateLevel('request');
    }
}
