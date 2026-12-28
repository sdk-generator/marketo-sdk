<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Userservice\Management\V1\Users\ByUserid;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfUser, UpdateUserAttributesRequest};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class UpdateJsonApi extends MarketoSDK
{
    public static function postByUserid(
        string $userid,
        UpdateUserAttributesRequest $body,
        ?Connector $connector = null,
    ): ResponseOfUser|null {
        /** @var ResponseOfUser|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/userservice/management/v1/users/{userid}/update.json',
            path: new UriParams(['userid' => $userid]),
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfUser::class, 201 => null, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        );
        return $result;
    }
}
