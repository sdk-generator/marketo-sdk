<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\LandingPage\ById\Variable\VariableIdJson;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'value',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'value' => 'value',
        ],
    ];

    protected const array VALIDATION = [
        'value' => [
            'format' => 'int32',
        ],
    ];

    public int $value {
        set {
            $this->assigning('value', $value);
            $this->value = $value;
        }
    }

    public function __construct(int $value)
    {
        $this->value = $value;
        $this->validateLevel('request');
    }
}
