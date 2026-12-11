<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\Snippet\ById\ContentJson;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'content',
        'type',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public string $content;
    public \MarketoSDK\Enums\Type\IdContentJsonEnum $type;

    public function __construct(string $content, \MarketoSDK\Enums\Type\IdContentJsonEnum $type)
    {
        $this->content = $content;
        $this->type = $type;
        $this->validateLevel('request');
    }
}
