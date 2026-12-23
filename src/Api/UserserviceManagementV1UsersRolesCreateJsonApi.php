<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\Collections\AddRolesUsingPOSTResponse200;
use \MarketoSDK\DTOs\AddRolesRequest;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class UserserviceManagementV1UsersRolesCreateJsonApi extends MarketoSDK
{
    public static function postByUserid(
        string $userid,
        AddRolesRequest $body,
        ?Connector $connector = null,
    ): AddRolesUsingPOSTResponse200|null {
        /** @var AddRolesUsingPOSTResponse200|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/userservice/management/v1/users/{userid}/roles/create.json',
            path: new UriParams(['userid' => $userid]),
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => AddRolesUsingPOSTResponse200::class, 201 => null, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        );
        return $result;
    }
}
