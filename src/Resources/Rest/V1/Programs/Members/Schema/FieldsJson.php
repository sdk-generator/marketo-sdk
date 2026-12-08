<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\V1\Programs\Members\Schema;

final class FieldsJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/rest/v1/programs/members/schema/fields.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\LeadField',
    ];

    /**
     * Get Program Member Fields
     *
     * Retrieves metadata for all program member fields in the target instance. Required Permissions: Read-Write Schema Standard Field, Read-Write Schema Custom Field
     */
    public function get(?\MarketoSDK\Params\Query\Rest\V1\Programs\Members\Schema\FieldsJson\Get $query = null): \MarketoSDK\DTOs\ResponseOf\LeadField
    {
        /** @var \MarketoSDK\DTOs\ResponseOf\LeadField $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/rest/v1/programs/members/schema/fields.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\CreateLeadField',
        'requestBody' => [
            'type' => '\\MarketoSDK\\DTOs\\Create\\LeadField\\Request',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create Program Member Fields
     *
     * Create program member fields in the target instance. Required Permissions: Read-Write Schema Custom Field
     */
    public function post(\MarketoSDK\DTOs\Create\LeadField\Request $body): \MarketoSDK\DTOs\ResponseOf\CreateLeadField
    {
        /** @var \MarketoSDK\DTOs\ResponseOf\CreateLeadField $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }
}
