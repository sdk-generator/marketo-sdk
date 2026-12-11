<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Bulk\V1\LeadsJson;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'format',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array VALIDATION = [
        'listId' => [
            'format' => 'int32',
        ],
    ];

    public \MarketoSDK\Enums\Format\NameImportJsonEnum $format;
    public ?int $listId {
        set {
            $this->assigning('listId', $value);
            $this->listId = $value;
        }
    }
    public ?string $lookupField;
    public ?string $partitionName;

    public function __construct(\MarketoSDK\Enums\Format\NameImportJsonEnum $format, int|null|\SDKGenerator\Runtime\Omitted $listId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $lookupField = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $partitionName = \SDKGenerator\Runtime\Omitted::Value)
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
