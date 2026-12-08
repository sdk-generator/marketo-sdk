<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\V1\Activities\LeadchangesJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'fields',
        'nextPageToken',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'batchSize' => 'batchSize',
            'fields' => 'fields',
            'leadIds' => 'leadIds',
            'listId' => 'listId',
            'nextPageToken' => 'nextPageToken',
        ],
    ];

    protected const array SERIALIZATION = [
        'fields' => 'multi',
        'leadIds' => 'multi',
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
        'leadIds' => [
            'items' => [
                'type' => 'int',
                'rules' => [],
            ],
        ],
        'listId' => [
            'format' => 'int32',
        ],
    ];

    public ?int $batchSize {
        set {
            $this->assigning('batchSize', $value);
            $this->batchSize = $value;
        }
    }
    /** @var list<string> */
    public array $fields;
    /** @var list<int>|null */
    public ?array $leadIds;
    public ?int $listId {
        set {
            $this->assigning('listId', $value);
            $this->listId = $value;
        }
    }
    public string $nextPageToken;

    /**
     * @param list<string> $fields
     * @param list<int>|null|\SDKGenerator\Runtime\Omitted $leadIds
     */
    public function __construct(array $fields, string $nextPageToken, int|null|\SDKGenerator\Runtime\Omitted $batchSize = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $leadIds = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $listId = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($batchSize !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->batchSize = $batchSize;
        }
        $this->fields = $fields;
        if ($leadIds !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->leadIds = $leadIds;
        }
        if ($listId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->listId = $listId;
        }
        $this->nextPageToken = $nextPageToken;
        $this->validateLevel('request');
    }
}
