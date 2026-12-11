<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\V1\Customobjects\SchemaJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array SERIALIZATION = [
        'names' => 'multi',
    ];

    protected const array VALIDATION = [
        'names' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    /** @var list<string>|null */
    public ?array $names;
    public ?\MarketoSDK\Enums\StateEnum $state;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $names
     */
    public function __construct(array|null|\SDKGenerator\Runtime\Omitted $names = \SDKGenerator\Runtime\Omitted::Value, \MarketoSDK\Enums\StateEnum|null|\SDKGenerator\Runtime\Omitted $state = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($names !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->names = $names;
        }
        if ($state !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->state = $state;
        }
        $this->validateLevel('request');
    }
}
