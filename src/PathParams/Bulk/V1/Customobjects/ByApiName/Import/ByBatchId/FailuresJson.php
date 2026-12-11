<?php

declare(strict_types=1);

namespace MarketoSDK\PathParams\Bulk\V1\Customobjects\ByApiName\Import\ByBatchId;

final class FailuresJson extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'apiName',
        'batchId',
    ];

    protected const array VALIDATION = [
        'batchId' => [
            'format' => 'int32',
        ],
    ];

    public string $apiName;
    public int $batchId {
        set {
            $this->assigning('batchId', $value);
            $this->batchId = $value;
        }
    }

    public function __construct(string $apiName, int $batchId)
    {
        $this->apiName = $apiName;
        $this->batchId = $batchId;
        $this->validateLevel('request');
    }
}
