<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\V1\Opportunities\Roles;

final class DeleteJson extends \MarketoSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/rest/v1/opportunities/roles/delete.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\CustomObject',
        'requestBody' => [
            'type' => '\\MarketoSDK\\DTOs\\Delete\\CustomObject\\Request',
            'nullable' => false,
            'required' => false,
            'rules' => [],
        ],
    ];

    /**
     * Delete Opportunity Roles
     *
     * Deletes a list of opportunities from the target instance. Required Permissions: Read-Write Named Opportunity
     */
    public function post(\MarketoSDK\DTOs\Delete\CustomObject\Request|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \MarketoSDK\DTOs\ResponseOf\CustomObject
    {
        /** @var \MarketoSDK\DTOs\ResponseOf\CustomObject $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }
}
