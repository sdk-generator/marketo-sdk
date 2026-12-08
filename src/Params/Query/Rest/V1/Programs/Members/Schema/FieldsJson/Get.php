<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\V1\Programs\Members\Schema\FieldsJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'batchSize' => 'batchSize',
            'nextPageToken' => 'nextPageToken',
        ],
    ];

    protected const array VALIDATION = [
        'batchSize' => [
            'format' => 'int32',
        ],
    ];

    public ?int $batchSize {
        set {
            $this->assigning('batchSize', $value);
            $this->batchSize = $value;
        }
    }
    public ?string $nextPageToken;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $batchSize = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $nextPageToken = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($batchSize !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->batchSize = $batchSize;
        }
        if ($nextPageToken !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->nextPageToken = $nextPageToken;
        }
        $this->validateLevel('request');
    }
}
