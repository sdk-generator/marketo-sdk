<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfEmailContentResponse, ResponseOfIdResponse, UpdateEmailComponentDataRequest};
use \MarketoSDK\Path\IdPathdb55e3c2;
use \MarketoSDK\Query\GetEmailContentByIdUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1EmailContentJsonApi extends MarketoSDK
{
    public static function getById(
        IdPathdb55e3c2 $path,
        ?GetEmailContentByIdUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfEmailContentResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/email/{id}/content.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfEmailContentResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postById(
        IdPathdb55e3c2 $path,
        UpdateEmailComponentDataRequest $body,
        ?Connector $connector = null,
    ): ResponseOfIdResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/email/{id}/content.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfIdResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
