<?php

declare(strict_types=1);

namespace MarketoSDK\PathParams\Rest\Asset\V1\Form\ByFormId\Field\ByFieldId;

final class VisibilityJson extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'fieldId',
        'formId',
    ];

    protected const array VALIDATION = [
        'formId' => [
            'format' => 'int32',
        ],
    ];

    public string $fieldId;
    public int $formId {
        set {
            $this->assigning('formId', $value);
            $this->formId = $value;
        }
    }

    public function __construct(string $fieldId, int $formId)
    {
        $this->fieldId = $fieldId;
        $this->formId = $formId;
        $this->validateLevel('request');
    }
}
