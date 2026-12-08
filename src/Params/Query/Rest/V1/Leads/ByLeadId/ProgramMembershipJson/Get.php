<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\V1\Leads\ByLeadId\ProgramMembershipJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'batchSize' => 'batchSize',
            'earliestUpdatedAt' => 'earliestUpdatedAt',
            'filterType' => 'filterType',
            'filterValues' => 'filterValues',
            'latestUpdatedAt' => 'latestUpdatedAt',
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
    public ?string $earliestUpdatedAt;
    public ?string $filterType;
    /** @var list<string>|null */
    public ?array $filterValues;
    public ?string $latestUpdatedAt;
    public ?string $nextPageToken;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $filterValues
     */
    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $batchSize = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $earliestUpdatedAt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $filterType = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $filterValues = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $latestUpdatedAt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $nextPageToken = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($batchSize !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->batchSize = $batchSize;
        }
        if ($earliestUpdatedAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->earliestUpdatedAt = $earliestUpdatedAt;
        }
        if ($filterType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->filterType = $filterType;
        }
        if ($filterValues !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->filterValues = $filterValues;
        }
        if ($latestUpdatedAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->latestUpdatedAt = $latestUpdatedAt;
        }
        if ($nextPageToken !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->nextPageToken = $nextPageToken;
        }
        $this->validateLevel('request');
    }
}
