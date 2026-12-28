<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CreateFileRequest, ResponseOfFileResponse};
use \MarketoSDK\Query\Rest\Asset\V1\FilesJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class FilesJsonApi extends MarketoSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfFileResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/files.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfFileResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        CreateFileRequest $body,
        ?Connector $connector = null,
    ): ResponseOfFileResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/files.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfFileResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
