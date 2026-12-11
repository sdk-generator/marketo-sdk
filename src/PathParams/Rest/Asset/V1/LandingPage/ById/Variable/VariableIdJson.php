<?php

declare(strict_types=1);

namespace MarketoSDK\PathParams\Rest\Asset\V1\LandingPage\ById\Variable;

final class VariableIdJson extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'id',
        'variableId',
    ];

    protected const array VALIDATION = [
        'id' => [
            'format' => 'int32',
        ],
    ];

    public int $id {
        set {
            $this->assigning('id', $value);
            $this->id = $value;
        }
    }
    public string $variableId;

    public function __construct(int $id, string $variableId)
    {
        $this->id = $id;
        $this->variableId = $variableId;
        $this->validateLevel('request');
    }
}
