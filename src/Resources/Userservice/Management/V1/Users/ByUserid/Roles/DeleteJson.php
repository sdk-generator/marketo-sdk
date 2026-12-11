<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Userservice\Management\V1\Users\ByUserid\Roles;

final class DeleteJson extends \MarketoSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/userservice/management/v1/users/{userid}/roles/delete.json',
        'errorResponses' => [
            401 => [
                'type' => null,
                'schemaNullable' => false,
            ],
            403 => [
                'type' => null,
                'schemaNullable' => false,
            ],
            404 => [
                'type' => null,
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\MarketoSDK\\Collections\\User\\RoleWorkspaceArray',
        'requestBody' => [
            'type' => '\\MarketoSDK\\DTOs\\Delete\\Roles\\Request',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Delete Roles
     *
     * Delete roles from user.  Required Permissions: Access User Management Api and Access Users
     */
    public function post(string $userid, \MarketoSDK\DTOs\Delete\Roles\Request $body): \MarketoSDK\Collections\User\RoleWorkspaceArray
    {
        /** @var \MarketoSDK\Collections\User\RoleWorkspaceArray $result */
        $result = $this->executeInputs(self::operation(self::POST), path: ['userid' => $userid], body: $body);
        return $result;
    }
}
