<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\V1\Leads\ByLeadId;

final class MergeJson extends \MarketoSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/rest/v1/leads/{leadId}/merge.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseWithoutResult',
    ];

    /**
     * Merge Leads
     *
     * Merges two or more known lead records into a single lead record. Required Permissions: Read-Write Lead
     */
    public function post(int $leadId, ?\MarketoSDK\Params\Query\Rest\V1\Leads\ByLeadId\MergeJson\Post $query = null): \MarketoSDK\DTOs\ResponseWithoutResult
    {
        /** @var \MarketoSDK\DTOs\ResponseWithoutResult $result */
        $result = $this->executeInputs(self::operation(self::POST), path: ['leadId' => $leadId], query: $query);
        return $result;
    }
}
