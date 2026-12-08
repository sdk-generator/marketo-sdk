<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\V1\Lead\LeadIdJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'fields' => 'fields',
        ],
    ];

    protected const array SERIALIZATION = [
        'fields' => 'multi',
    ];

    protected const array VALIDATION = [
        'fields' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    /** @var list<string>|null */
    public ?array $fields;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $fields
     */
    public function __construct(array|null|\SDKGenerator\Runtime\Omitted $fields = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($fields !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->fields = $fields;
        }
        $this->validateLevel('request');
    }
}
