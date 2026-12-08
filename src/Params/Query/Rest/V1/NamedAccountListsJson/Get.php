<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\V1\NamedAccountListsJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'filterType',
        'filterValues',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'batchSize' => 'batchSize',
            'filterType' => 'filterType',
            'filterValues' => 'filterValues',
            'nextPageToken' => 'nextPageToken',
        ],
    ];

    protected const array SERIALIZATION = [
        'filterValues' => 'multi',
    ];

    protected const array VALIDATION = [
        'batchSize' => [
            'format' => 'int32',
        ],
        'filterValues' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    public ?int $batchSize {
        set {
            $this->assigning('batchSize', $value);
            $this->batchSize = $value;
        }
    }
    public string $filterType;
    /** @var list<string> */
    public array $filterValues;
    public ?string $nextPageToken;

    /**
     * @param list<string> $filterValues
     */
    public function __construct(string $filterType, array $filterValues, int|null|\SDKGenerator\Runtime\Omitted $batchSize = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $nextPageToken = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($batchSize !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->batchSize = $batchSize;
        }
        $this->filterType = $filterType;
        $this->filterValues = $filterValues;
        if ($nextPageToken !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->nextPageToken = $nextPageToken;
        }
        $this->validateLevel('request');
    }
}
