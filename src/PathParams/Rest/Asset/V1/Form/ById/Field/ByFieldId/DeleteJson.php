<?php

declare(strict_types=1);

namespace MarketoSDK\PathParams\Rest\Asset\V1\Form\ById\Field\ByFieldId;

final class DeleteJson extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'fieldId',
        'id',
    ];

    protected const array VALIDATION = [
        'id' => [
            'format' => 'int32',
        ],
    ];

    public string $fieldId;
    public int $id {
        set {
            $this->assigning('id', $value);
            $this->id = $value;
        }
    }

    public function __construct(string $fieldId, int $id)
    {
        $this->fieldId = $fieldId;
        $this->id = $id;
        $this->validateLevel('request');
    }
}
