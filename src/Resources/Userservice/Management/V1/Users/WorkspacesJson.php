<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Userservice\Management\V1\Users;

final class WorkspacesJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/userservice/management/v1/users/workspaces.json',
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
        'responseType' => '\\MarketoSDK\\Collections\\ResponseOf\\WorkspaceArray',
    ];

    /**
     * Get Workspaces
     *
     * Retrieve list of workspace records.  Required Permissions: Access User Management Api and Access Users
     */
    public function get(): \MarketoSDK\Collections\ResponseOf\WorkspaceArray
    {
        /** @var \MarketoSDK\Collections\ResponseOf\WorkspaceArray $result */
        $result = $this->executeInputs(self::operation(self::GET));
        return $result;
    }
}
