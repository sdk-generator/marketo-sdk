<?php

declare(strict_types=1);

namespace MarketoSDK\PathParams\Rest\Asset\V1\Email\ById\Content\ByModuleId;

final class DuplicateJson extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'id',
        'moduleId',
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
    public string $moduleId;

    public function __construct(int $id, string $moduleId)
    {
        $this->id = $id;
        $this->moduleId = $moduleId;
        $this->validateLevel('request');
    }
}
