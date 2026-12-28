<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Email;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfEmailResponse, UpdateEmailMetaDataRequest};
use \MarketoSDK\Path\Rest\Asset\V1\Email\IdJson;
use \MarketoSDK\Query\Rest\Asset\V1\Email\IdJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class IdJsonApi extends MarketoSDK
{
    public static function get(
        IdJson $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfEmailResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/email/{id}.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfEmailResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        IdJson $path,
        UpdateEmailMetaDataRequest $body,
        ?Connector $connector = null,
    ): ResponseOfEmailResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/email/{id}.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfEmailResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
