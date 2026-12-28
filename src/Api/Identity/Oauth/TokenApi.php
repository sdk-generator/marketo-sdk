<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Identity\Oauth;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfIdentity;
use \MarketoSDK\Query\Identity\Oauth\Token\{Get, Post};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class TokenApi extends MarketoSDK
{
    public static function get(
        Get $query,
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
        Post $query,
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
