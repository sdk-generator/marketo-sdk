<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\V1\Programs\ByProgramId\MembersJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'filterType',
        'filterValues',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'batchSize' => 'batchSize',
            'endAt' => 'endAt',
            'fields' => 'fields',
            'filterType' => 'filterType',
            'filterValues' => 'filterValues',
            'nextPageToken' => 'nextPageToken',
            'startAt' => 'startAt',
        ],
    ];

    protected const array SERIALIZATION = [
        'fields' => 'multi',
        'filterValues' => 'multi',
    ];

    protected const array VALIDATION = [
        'batchSize' => [
            'format' => 'int32',
        ],
        'fields' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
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
    public ?string $endAt;
    /** @var list<string>|null */
    public ?array $fields;
    public string $filterType;
    /** @var list<string> */
    public array $filterValues;
    public ?string $nextPageToken;
    public ?string $startAt;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $fields
     * @param list<string> $filterValues
     */
    public function __construct(string $filterType, array $filterValues, int|null|\SDKGenerator\Runtime\Omitted $batchSize = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $endAt = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $fields = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $nextPageToken = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $startAt = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($batchSize !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->batchSize = $batchSize;
        }
        if ($endAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->endAt = $endAt;
        }
        if ($fields !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->fields = $fields;
        }
        $this->filterType = $filterType;
        $this->filterValues = $filterValues;
        if ($nextPageToken !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->nextPageToken = $nextPageToken;
        }
        if ($startAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->startAt = $startAt;
        }
        $this->validateLevel('request');
    }
}
