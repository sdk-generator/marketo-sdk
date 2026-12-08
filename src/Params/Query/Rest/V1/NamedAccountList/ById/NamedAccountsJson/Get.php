<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\V1\NamedAccountList\ById\NamedAccountsJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'batchSize' => 'batchSize',
            'fields' => 'fields',
            'nextPageToken' => 'nextPageToken',
        ],
    ];

    protected const array SERIALIZATION = [
        'fields' => 'multi',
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
    ];

    public ?int $batchSize {
        set {
            $this->assigning('batchSize', $value);
            $this->batchSize = $value;
        }
    }
    /** @var list<string>|null */
    public ?array $fields;
    public ?string $nextPageToken;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $fields
     */
    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $batchSize = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $fields = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $nextPageToken = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($batchSize !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->batchSize = $batchSize;
        }
        if ($fields !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->fields = $fields;
        }
        if ($nextPageToken !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->nextPageToken = $nextPageToken;
        }
        $this->validateLevel('request');
    }
}
