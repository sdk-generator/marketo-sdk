<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\V1\Customobjects\Schema\ByApiName;

final class AddFieldJson extends \MarketoSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/rest/v1/customobjects/schema/{apiName}/addField.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\CustomObjectType',
        'requestBody' => [
            'type' => '\\MarketoSDK\\DTOs\\Add\\CustomObjectTypeFields\\Request',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Add Custom Object Type Fields
     *
     * Adds fields to custom object type. Required Permissions: Read-Write Custom Object Type
     */
    public function post(string $apiName, \MarketoSDK\DTOs\Add\CustomObjectTypeFields\Request $body): \MarketoSDK\DTOs\ResponseOf\CustomObjectType
    {
        /** @var \MarketoSDK\DTOs\ResponseOf\CustomObjectType $result */
        $result = $this->executeInputs(self::operation(self::POST), path: ['apiName' => $apiName], body: $body);
        return $result;
    }
}
