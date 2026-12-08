<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\ProgramsJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'earliestUpdatedAt' => 'earliestUpdatedAt',
            'filterType' => 'filterType',
            'latestUpdatedAt' => 'latestUpdatedAt',
            'maxReturn' => 'maxReturn',
            'offset' => 'offset',
        ],
    ];

    protected const array VALIDATION = [
        'maxReturn' => [
            'format' => 'int32',
        ],
        'offset' => [
            'format' => 'int32',
        ],
    ];

    public ?string $earliestUpdatedAt;
    public ?\MarketoSDK\Enums\Rest\Asset\V1\ProgramsJson\Get\Query\FilterTypeEnum $filterType;
    public ?string $latestUpdatedAt;
    public ?int $maxReturn {
        set {
            $this->assigning('maxReturn', $value);
            $this->maxReturn = $value;
        }
    }
    public ?int $offset {
        set {
            $this->assigning('offset', $value);
            $this->offset = $value;
        }
    }

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $earliestUpdatedAt = \SDKGenerator\Runtime\Omitted::Value, \MarketoSDK\Enums\Rest\Asset\V1\ProgramsJson\Get\Query\FilterTypeEnum|null|\SDKGenerator\Runtime\Omitted $filterType = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $latestUpdatedAt = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $maxReturn = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($earliestUpdatedAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->earliestUpdatedAt = $earliestUpdatedAt;
        }
        if ($filterType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->filterType = $filterType;
        }
        if ($latestUpdatedAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->latestUpdatedAt = $latestUpdatedAt;
        }
        if ($maxReturn !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->maxReturn = $maxReturn;
        }
        if ($offset !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->offset = $offset;
        }
        $this->validateLevel('request');
    }
}
