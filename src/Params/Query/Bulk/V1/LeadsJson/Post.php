<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Bulk\V1\LeadsJson;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'format',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'format' => 'format',
            'listId' => 'listId',
            'lookupField' => 'lookupField',
            'partitionName' => 'partitionName',
        ],
    ];

    protected const array VALIDATION = [
        'listId' => [
            'format' => 'int32',
        ],
    ];

    public \MarketoSDK\Enums\Bulk\V1\LeadsJson\Post\Query\QueryFormatEnum $format;
    public ?int $listId {
        set {
            $this->assigning('listId', $value);
            $this->listId = $value;
        }
    }
    public ?string $lookupField;
    public ?string $partitionName;

    public function __construct(\MarketoSDK\Enums\Bulk\V1\LeadsJson\Post\Query\QueryFormatEnum $format, int|null|\SDKGenerator\Runtime\Omitted $listId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $lookupField = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $partitionName = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->format = $format;
        if ($listId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->listId = $listId;
        }
        if ($lookupField !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->lookupField = $lookupField;
        }
        if ($partitionName !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->partitionName = $partitionName;
        }
        $this->validateLevel('request');
    }
}
