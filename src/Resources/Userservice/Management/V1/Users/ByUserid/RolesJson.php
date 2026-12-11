<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Userservice\Management\V1\Users\ByUserid;

final class RolesJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/userservice/management/v1/users/{userid}/roles.json',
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
    ];

    /**
     * Get Roles and Workspaces by Id
     *
     * Get roles and workspaces for a given user.  Required Permissions: Access User Management Api and Access Users
     */
    public function get(string $userid): \MarketoSDK\Collections\User\RoleWorkspaceArray
    {
        /** @var \MarketoSDK\Collections\User\RoleWorkspaceArray $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['userid' => $userid]);
        return $result;
    }
}
