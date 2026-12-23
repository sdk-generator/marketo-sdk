<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\Collections\{GetRolesUsingGETResponse200, GetUserRolesAndWorkspacesUsingGETResponse200};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class UserserviceManagementV1UsersRolesJsonApi extends MarketoSDK
{
    public static function get(
        ?Connector $connector = null,
    ): GetRolesUsingGETResponse200 {
        /** @var GetRolesUsingGETResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/userservice/management/v1/users/roles.json',
            auth: [],
            responses: [200 => GetRolesUsingGETResponse200::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByUserid(
        string $userid,
        ?Connector $connector = null,
    ): GetUserRolesAndWorkspacesUsingGETResponse200 {
        /** @var GetUserRolesAndWorkspacesUsingGETResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/userservice/management/v1/users/{userid}/roles.json',
            path: new UriParams(['userid' => $userid]),
            auth: [],
            responses: [200 => GetUserRolesAndWorkspacesUsingGETResponse200::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
