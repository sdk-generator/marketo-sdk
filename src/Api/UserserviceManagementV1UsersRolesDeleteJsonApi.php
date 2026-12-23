<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\Collections\DeleteRolesUsingPOSTResponse200;
use \MarketoSDK\DTOs\DeleteRolesRequest;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class UserserviceManagementV1UsersRolesDeleteJsonApi extends MarketoSDK
{
    public static function postByUserid(
        string $userid,
        DeleteRolesRequest $body,
        ?Connector $connector = null,
    ): DeleteRolesUsingPOSTResponse200 {
        /** @var DeleteRolesUsingPOSTResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/userservice/management/v1/users/{userid}/roles/delete.json',
            path: new UriParams(['userid' => $userid]),
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => DeleteRolesUsingPOSTResponse200::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
