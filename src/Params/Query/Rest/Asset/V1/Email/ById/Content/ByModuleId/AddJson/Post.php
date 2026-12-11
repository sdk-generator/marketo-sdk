<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\Email\ById\Content\ByModuleId\AddJson;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'index',
        'name',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array VALIDATION = [
        'index' => [
            'format' => 'int32',
        ],
    ];

    public int $index {
        set {
            $this->assigning('index', $value);
            $this->index = $value;
        }
    }
    public string $name;

    public function __construct(int $index, string $name)
    {
        $this->index = $index;
        $this->name = $name;
        $this->validateLevel('request');
    }
}
