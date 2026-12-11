<?php

declare(strict_types=1);

namespace MarketoSDK\PathParams\Rest\Asset\V1\Form\ById\FieldSet\ByFieldSetId\Field\ByFieldId;

final class DeleteJson extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'fieldId',
        'fieldSetId',
        'id',
    ];

    protected const array VALIDATION = [
        'id' => [
            'format' => 'int32',
        ],
    ];

    public string $fieldId;
    public string $fieldSetId;
    public int $id {
        set {
            $this->assigning('id', $value);
            $this->id = $value;
        }
    }

    public function __construct(string $fieldId, string $fieldSetId, int $id)
    {
        $this->fieldId = $fieldId;
        $this->fieldSetId = $fieldSetId;
        $this->id = $id;
        $this->validateLevel('request');
    }
}
