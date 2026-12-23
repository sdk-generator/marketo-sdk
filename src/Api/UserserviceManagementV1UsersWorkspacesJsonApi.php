<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\Collections\GetWorkspacesUsingGETResponse200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class UserserviceManagementV1UsersWorkspacesJsonApi extends MarketoSDK
{
    public static function get(
        ?Connector $connector = null,
    ): GetWorkspacesUsingGETResponse200 {
        /** @var GetWorkspacesUsingGETResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/userservice/management/v1/users/workspaces.json',
            auth: [],
            responses: [200 => GetWorkspacesUsingGETResponse200::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
