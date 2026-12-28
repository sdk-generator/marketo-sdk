<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Userservice\Management\V1\Users;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\Collections\ResponseOfWorkspaceArray;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class WorkspacesJsonApi extends MarketoSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ResponseOfWorkspaceArray {
        /** @var ResponseOfWorkspaceArray $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/userservice/management/v1/users/workspaces.json',
            auth: [],
            responses: [200 => ResponseOfWorkspaceArray::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
