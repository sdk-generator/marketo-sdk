<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{
    ResponseOfGetEmailFullContentResponse, ResponseOfUpdateEmailFullContentResponse, UpdateEmailFullContentRequest
};
use \MarketoSDK\Path\IdPathf56f89c8;
use \MarketoSDK\Query\GetEmailFullContentUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1EmailFullContentJsonApi extends MarketoSDK
{
    public static function getById(
        IdPathf56f89c8 $path,
        ?GetEmailFullContentUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfGetEmailFullContentResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/email/{id}/fullContent.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfGetEmailFullContentResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postById(
        IdPathf56f89c8 $path,
        UpdateEmailFullContentRequest $body,
        ?Connector $connector = null,
    ): ResponseOfUpdateEmailFullContentResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/email/{id}/fullContent.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfUpdateEmailFullContentResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
