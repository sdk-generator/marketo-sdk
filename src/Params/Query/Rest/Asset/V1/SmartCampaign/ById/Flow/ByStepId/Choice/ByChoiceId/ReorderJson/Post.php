<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\SmartCampaign\ById\Flow\ByStepId\Choice\ByChoiceId\ReorderJson;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'newSeqNumZeroBased',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'newSeqNumZeroBased' => 'newSeqNumZeroBased',
        ],
    ];

    protected const array VALIDATION = [
        'newSeqNumZeroBased' => [
            'format' => 'int32',
        ],
    ];

    public int $newSeqNumZeroBased {
        set {
            $this->assigning('newSeqNumZeroBased', $value);
            $this->newSeqNumZeroBased = $value;
        }
    }

    public function __construct(int $newSeqNumZeroBased)
    {
        $this->newSeqNumZeroBased = $newSeqNumZeroBased;
        $this->validateLevel('request');
    }
}
