<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\Snippet\ById\ContentJson;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'content',
        'type',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'content' => 'content',
            'type' => 'type',
        ],
    ];

    public string $content;
    public \MarketoSDK\Enums\Rest\Asset\V1\Snippet\ById\ContentJson\Post\Query\QueryTypeEnum $type;

    public function __construct(string $content, \MarketoSDK\Enums\Rest\Asset\V1\Snippet\ById\ContentJson\Post\Query\QueryTypeEnum $type)
    {
        $this->content = $content;
        $this->type = $type;
        $this->validateLevel('request');
    }
}
