<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{InviteUserRequest, ResponseOfInvitedUser};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class UserserviceManagementV1UsersInviteJsonApi extends MarketoSDK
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

    public static function getByUserid(
        string $userid,
        ?Connector $connector = null,
    ): ResponseOfInvitedUser {
        /** @var ResponseOfInvitedUser $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/userservice/management/v1/users/{userid}/invite.json',
            path: new UriParams(['userid' => $userid]),
            auth: [],
            responses: [200 => ResponseOfInvitedUser::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
