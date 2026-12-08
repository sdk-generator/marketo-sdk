<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\Asset\V1\Form;

final class FieldsJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/rest/asset/v1/form/fields.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\FieldsMetaData\\Response',
    ];

    /**
     * Get Available Form Fields
     *
     * Retrieves a list of all valid fields for use in forms. Required Permissions: Read-Only Assets, Read-Write Assets
     */
    public function get(?\MarketoSDK\Params\Query\Rest\Asset\V1\Form\FieldsJson\Get $query = null): \MarketoSDK\DTOs\ResponseOf\FieldsMetaData\Response
    {
        /** @var \MarketoSDK\DTOs\ResponseOf\FieldsMetaData\Response $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
