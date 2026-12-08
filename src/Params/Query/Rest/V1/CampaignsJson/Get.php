<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\V1\CampaignsJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'batchSize' => 'batchSize',
            'id' => 'id',
            'isTriggerable' => 'isTriggerable',
            'name' => 'name',
            'nextPageToken' => 'nextPageToken',
            'programName' => 'programName',
            'workspaceName' => 'workspaceName',
        ],
    ];

    protected const array SERIALIZATION = [
        'id' => 'multi',
        'name' => 'multi',
        'programName' => 'multi',
        'workspaceName' => 'multi',
    ];

    protected const array VALIDATION = [
        'batchSize' => [
            'format' => 'int32',
        ],
        'id' => [
            'items' => [
                'type' => 'int',
                'rules' => [
                    'format' => 'int32',
                ],
            ],
        ],
        'name' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'programName' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'workspaceName' => [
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
    /** @var list<int>|null */
    public ?array $id;
    public ?bool $isTriggerable;
    /** @var list<string>|null */
    public ?array $name;
    public ?string $nextPageToken;
    /** @var list<string>|null */
    public ?array $programName;
    /** @var list<string>|null */
    public ?array $workspaceName;

    /**
     * @param list<int>|null|\SDKGenerator\Runtime\Omitted $id
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $name
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $programName
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $workspaceName
     */
    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $batchSize = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $id = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $isTriggerable = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $name = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $nextPageToken = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $programName = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $workspaceName = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($batchSize !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->batchSize = $batchSize;
        }
        if ($id !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->id = $id;
        }
        if ($isTriggerable !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->isTriggerable = $isTriggerable;
        }
        if ($name !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->name = $name;
        }
        if ($nextPageToken !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->nextPageToken = $nextPageToken;
        }
        if ($programName !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->programName = $programName;
        }
        if ($workspaceName !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->workspaceName = $workspaceName;
        }
        $this->validateLevel('request');
    }
}
