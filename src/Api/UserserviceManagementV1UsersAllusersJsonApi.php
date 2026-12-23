<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\Collections\GetUsersUsingGETResponse200;
use \MarketoSDK\Query\GetUsersUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class UserserviceManagementV1UsersAllusersJsonApi extends MarketoSDK
{
    public static function get(
        ?GetUsersUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): GetUsersUsingGETResponse200 {
        /** @var GetUsersUsingGETResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/userservice/management/v1/users/allusers.json',
            query: $query,
            auth: [],
            responses: [200 => GetUsersUsingGETResponse200::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
