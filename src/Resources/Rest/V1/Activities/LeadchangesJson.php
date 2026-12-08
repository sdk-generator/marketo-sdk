<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\V1\Activities;

final class LeadchangesJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/rest/v1/activities/leadchanges.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\LeadChange',
    ];

    /**
     * Get Lead Changes
     *
     * Returns a list of Data Value Changes and New Lead activities after a given datetime. Beginning 2026-09-30, calls to the `Get Lead Activities` and `Get Lead Changes` endpoints which includes the `listId` parameter will fail (error code 1003) if the target lists contain 10,000 or more leads. To avoid service disruptions, ensure that calls are properly scoped to avoid this limit. Required Permissions: Read-Only Activity, Read-Write Activity
     */
    public function get(?\MarketoSDK\Params\Query\Rest\V1\Activities\LeadchangesJson\Get $query = null): \MarketoSDK\DTOs\ResponseOf\LeadChange
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \MarketoSDK\DTOs\ResponseOf\LeadChange $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
