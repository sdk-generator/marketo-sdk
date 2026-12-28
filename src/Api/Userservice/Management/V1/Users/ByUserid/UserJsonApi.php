<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Userservice\Management\V1\Users\ByUserid;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfUser;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class UserJsonApi extends MarketoSDK
{
    public static function getByUserid(
        string $userid,
        ?Connector $connector = null,
    ): ResponseOfUser {
        /** @var ResponseOfUser $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/userservice/management/v1/users/{userid}/user.json',
            path: new UriParams(['userid' => $userid]),
            auth: [],
            responses: [200 => ResponseOfUser::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
