<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Bulk\V1\Program\Members;

final class ExportJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/bulk/v1/program/members/export.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\ExportResponseWithToken',
    ];

    /**
     * Get Export Program Member Jobs
     *
     * Returns a list of export jobs that were created in the past 7 days. Required Permissions: Read-Only Lead
     */
    public function get(?\MarketoSDK\Params\Query\Bulk\V1\Program\Members\ExportJson\Get $query = null): \MarketoSDK\DTOs\ResponseOf\ExportResponseWithToken
    {
        /** @var \MarketoSDK\DTOs\ResponseOf\ExportResponseWithToken $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
