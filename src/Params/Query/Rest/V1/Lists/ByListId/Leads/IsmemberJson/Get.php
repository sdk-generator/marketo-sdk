<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\V1\Lists\ByListId\Leads\IsmemberJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'id' => 'id',
        ],
    ];

    protected const array SERIALIZATION = [
        'id' => 'multi',
    ];

    protected const array VALIDATION = [
        'id' => [
            'items' => [
                'type' => 'int',
                'rules' => [
                    'format' => 'int32',
                ],
            ],
        ],
    ];

    /** @var list<int>|null */
    public ?array $id;

    /**
     * @param list<int>|null|\SDKGenerator\Runtime\Omitted $id
     */
    public function __construct(array|null|\SDKGenerator\Runtime\Omitted $id = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($id !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->id = $id;
        }
        $this->validateLevel('request');
    }
}
