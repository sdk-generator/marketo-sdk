<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\V1\ActivitiesJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'activityTypeIds',
        'nextPageToken',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'activityTypeIds' => 'activityTypeIds',
            'assetIds' => 'assetIds',
            'batchSize' => 'batchSize',
            'leadIds' => 'leadIds',
            'listId' => 'listId',
            'nextPageToken' => 'nextPageToken',
        ],
    ];

    protected const array SERIALIZATION = [
        'activityTypeIds' => 'multi',
        'assetIds' => 'multi',
        'leadIds' => 'multi',
    ];

    protected const array VALIDATION = [
        'activityTypeIds' => [
            'items' => [
                'type' => 'int',
                'rules' => [
                    'format' => 'int32',
                ],
            ],
        ],
        'assetIds' => [
            'items' => [
                'type' => 'int',
                'rules' => [
                    'format' => 'int32',
                ],
            ],
        ],
        'batchSize' => [
            'format' => 'int32',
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

    /** @var list<int> */
    public array $activityTypeIds;
    /** @var list<int>|null */
    public ?array $assetIds;
    public ?int $batchSize {
        set {
            $this->assigning('batchSize', $value);
            $this->batchSize = $value;
        }
    }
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
     * @param list<int> $activityTypeIds
     * @param list<int>|null|\SDKGenerator\Runtime\Omitted $assetIds
     * @param list<int>|null|\SDKGenerator\Runtime\Omitted $leadIds
     */
    public function __construct(array $activityTypeIds, string $nextPageToken, array|null|\SDKGenerator\Runtime\Omitted $assetIds = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $batchSize = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $leadIds = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $listId = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->activityTypeIds = $activityTypeIds;
        if ($assetIds !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->assetIds = $assetIds;
        }
        if ($batchSize !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->batchSize = $batchSize;
        }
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
