<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CreateEmailRequest, ResponseOfEmailResponse};
use \MarketoSDK\Query\Rest\Asset\V1\EmailsJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class EmailsJsonApi extends MarketoSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfEmailResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/emails.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfEmailResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        CreateEmailRequest $body,
        ?Connector $connector = null,
    ): ResponseOfEmailResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/emails.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfEmailResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
