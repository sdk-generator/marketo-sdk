<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Bulk\V1\Activities;

final class ExportJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/bulk/v1/activities/export.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\ExportResponseWithToken',
    ];

    /**
     * Get Export Activity Jobs
     *
     * Returns a list of export jobs that were created in the past 7 days. Required Permissions: Read-Only Activity
     */
    public function get(?\MarketoSDK\Params\Query\Bulk\V1\Activities\ExportJson\Get $query = null): \MarketoSDK\DTOs\ResponseOf\ExportResponseWithToken
    {
        /** @var \MarketoSDK\DTOs\ResponseOf\ExportResponseWithToken $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
