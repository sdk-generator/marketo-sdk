<?php

declare(strict_types=1);

namespace MarketoSDK\PathParams\Rest\Asset\V1\Email\ById\Variable;

final class NameJson extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'id',
        'name',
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
    public string $name;

    public function __construct(int $id, string $name)
    {
        $this->id = $id;
        $this->name = $name;
        $this->validateLevel('request');
    }
}
