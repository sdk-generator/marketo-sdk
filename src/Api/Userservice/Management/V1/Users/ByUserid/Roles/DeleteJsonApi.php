<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Userservice\Management\V1\Users\ByUserid\Roles;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\Collections\UserRoleWorkspaceArray;
use \MarketoSDK\DTOs\DeleteRolesRequest;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class DeleteJsonApi extends MarketoSDK
{
    public static function postByUserid(
        string $userid,
        DeleteRolesRequest $body,
        ?Connector $connector = null,
    ): UserRoleWorkspaceArray {
        /** @var UserRoleWorkspaceArray $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/userservice/management/v1/users/{userid}/roles/delete.json',
            path: new UriParams(['userid' => $userid]),
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => UserRoleWorkspaceArray::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
