<?php

declare(strict_types=1);

namespace MarketoSDK\PathParams\Rest\Asset\V1\SmartCampaign\ById\Flow\ByStepId;

final class AddChoiceJson extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'id',
        'stepId',
    ];

    protected const array VALIDATION = [
        'id' => [
            'format' => 'int32',
        ],
        'stepId' => [
            'format' => 'int32',
        ],
    ];

    public int $id {
        set {
            $this->assigning('id', $value);
            $this->id = $value;
        }
    }
    public int $stepId {
        set {
            $this->assigning('stepId', $value);
            $this->stepId = $value;
        }
    }

    public function __construct(int $id, int $stepId)
    {
        $this->id = $id;
        $this->stepId = $stepId;
        $this->validateLevel('request');
    }
}
