<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\V1\Leads\ByLeadId\MergeJson;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'leadId' => 'leadId',
            'leadIds' => 'leadIds',
            'mergeInCRM' => 'mergeInCRM',
        ],
    ];

    protected const array SERIALIZATION = [
        'leadIds' => 'multi',
    ];

    protected const array VALIDATION = [
        'leadIds' => [
            'items' => [
                'type' => 'int',
                'rules' => [],
            ],
        ],
    ];

    public ?int $leadId;
    /** @var list<int>|null */
    public ?array $leadIds;
    public ?bool $mergeInCRM;

    /**
     * @param list<int>|null|\SDKGenerator\Runtime\Omitted $leadIds
     */
    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $leadId = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $leadIds = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $mergeInCRM = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($leadId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->leadId = $leadId;
        }
        if ($leadIds !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->leadIds = $leadIds;
        }
        if ($mergeInCRM !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->mergeInCRM = $mergeInCRM;
        }
        $this->validateLevel('request');
    }
}
