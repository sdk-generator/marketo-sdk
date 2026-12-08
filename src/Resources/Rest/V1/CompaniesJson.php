<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\V1;

final class CompaniesJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/rest/v1/companies.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\Company',
    ];

    /**
     * Get Companies
     *
     * Retrieves company records from the destination instance based on the submitted filter. Required Permissions: Read-Only Company, Read-Write Company
     */
    public function get(?\MarketoSDK\Params\Query\Rest\V1\CompaniesJson\Get $query = null): \MarketoSDK\DTOs\ResponseOf\Company
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \MarketoSDK\DTOs\ResponseOf\Company $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/rest/v1/companies.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\Company',
        'requestBody' => [
            'type' => '\\MarketoSDK\\DTOs\\Sync\\Company\\Request',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Sync Companies
     *
     * Allows inserting, updating, or upserting of company records into Marketo. Required Permissions: Read-Write Company
     */
    public function post(\MarketoSDK\DTOs\Sync\Company\Request $body): \MarketoSDK\DTOs\ResponseOf\Company
    {
        /** @var \MarketoSDK\DTOs\ResponseOf\Company $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }
}
