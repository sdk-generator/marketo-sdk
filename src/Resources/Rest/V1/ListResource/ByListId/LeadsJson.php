<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\V1\ListResource\ByListId;

final class LeadsJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/rest/v1/list/{listId}/leads.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\LeadByListId',
        'validation' => [
            'listId' => [
                'format' => 'int32',
            ],
        ],
    ];

    /**
     * Get Leads By List Id
     *
     * Retrieves person records which are members of the given static list. Required Permissions: Read-Only Lead, Read-Write Lead
     */
    public function get(int $listId, ?\MarketoSDK\Params\Query\Rest\V1\ListResource\ByListId\LeadsJson\Get $query = null): \MarketoSDK\DTOs\ResponseOf\LeadByListId
    {
        /** @var \MarketoSDK\DTOs\ResponseOf\LeadByListId $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['listId' => $listId], query: $query);
        return $result;
    }
}
