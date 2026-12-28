<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Userservice\Management\V1\Users;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\Collections\ResponseOfRoleArray;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RolesJsonApi extends MarketoSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ResponseOfRoleArray {
        /** @var ResponseOfRoleArray $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/userservice/management/v1/users/roles.json',
            auth: [],
            responses: [200 => ResponseOfRoleArray::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
