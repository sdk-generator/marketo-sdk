<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\V1\Lists\ByListId\LeadsJson;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'id',
    ];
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

    /** @var list<int> */
    public array $id;

    /**
     * @param list<int> $id
     */
    public function __construct(array $id)
    {
        $this->id = $id;
        $this->validateLevel('request');
    }
}
