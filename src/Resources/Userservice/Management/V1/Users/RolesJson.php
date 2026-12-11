<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Userservice\Management\V1\Users;

final class RolesJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/userservice/management/v1/users/roles.json',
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
        'responseType' => '\\MarketoSDK\\Collections\\ResponseOf\\RoleArray',
    ];

    /**
     * Get Roles
     *
     * Retrieve list of all role records.  Required Permissions: Access User Management Api and Access Users
     */
    public function get(): \MarketoSDK\Collections\ResponseOf\RoleArray
    {
        /** @var \MarketoSDK\Collections\ResponseOf\RoleArray $result */
        $result = $this->executeInputs(self::operation(self::GET));
        return $result;
    }
}
