<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\V1\Lead;

final class LeadIdJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/rest/v1/lead/{leadId}.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\Lead',
    ];

    /**
     * Get Lead by Id
     *
     * Retrieves a single lead record through its Marketo id. Required Permissions: Read-Only Lead, Read-Write Lead
     */
    public function get(int $leadId, ?\MarketoSDK\Params\Query\Rest\V1\Lead\LeadIdJson\Get $query = null): \MarketoSDK\DTOs\ResponseOf\Lead
    {
        /** @var \MarketoSDK\DTOs\ResponseOf\Lead $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['leadId' => $leadId], query: $query);
        return $result;
    }
}
