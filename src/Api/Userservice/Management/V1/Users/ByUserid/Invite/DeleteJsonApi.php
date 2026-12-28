<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Userservice\Management\V1\Users\ByUserid\Invite;

use \MarketoSDK\MarketoSDK;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class DeleteJsonApi extends MarketoSDK
{
    public static function postByUserid(
        string $userid,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/userservice/management/v1/users/{userid}/invite/delete.json',
            path: new UriParams(['userid' => $userid]),
            auth: [],
            responses: [200 => null, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        );
    }
}
