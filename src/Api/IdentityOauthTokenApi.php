<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfIdentity;
use \MarketoSDK\Query\ClientIdClientSecretGrantTypeQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class IdentityOauthTokenApi extends MarketoSDK
{
    public static function get(
        ClientIdClientSecretGrantTypeQuery $query,
        ?Connector $connector = null,
    ): ResponseOfIdentity {
        return self::call(
            method: Methods::GET,
            uri: '/identity/oauth/token',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfIdentity::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        ClientIdClientSecretGrantTypeQuery $query,
        ?Connector $connector = null,
    ): ResponseOfIdentity {
        return self::call(
            method: Methods::POST,
            uri: '/identity/oauth/token',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfIdentity::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
