<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Userservice\Management\V1\Users;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\Collections\ResponseOfAllUsersArray;
use \MarketoSDK\Query\Userservice\Management\V1\Users\AllusersJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AllusersJsonApi extends MarketoSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfAllUsersArray {
        /** @var ResponseOfAllUsersArray $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/userservice/management/v1/users/allusers.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfAllUsersArray::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
