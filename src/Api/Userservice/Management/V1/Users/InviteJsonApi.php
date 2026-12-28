<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Userservice\Management\V1\Users;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\InviteUserRequest;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class InviteJsonApi extends MarketoSDK
{
    public static function post(
        InviteUserRequest $body,
        ?Connector $connector = null,
    ): string|null {
        /** @var string|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/userservice/management/v1/users/invite.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => 'string', 201 => null, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        );
        return $result;
    }
}
