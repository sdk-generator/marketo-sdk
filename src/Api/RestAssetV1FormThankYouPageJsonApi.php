<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfThankYouPageResponse, UpdateThankYouPageRequest};
use \MarketoSDK\Path\IdPathdb55e3c2;
use \MarketoSDK\Query\GetThankYouPageByIdUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1FormThankYouPageJsonApi extends MarketoSDK
{
    public static function getById(
        IdPathdb55e3c2 $path,
        ?GetThankYouPageByIdUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfThankYouPageResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/form/{id}/thankYouPage.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfThankYouPageResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postById(
        IdPathdb55e3c2 $path,
        UpdateThankYouPageRequest $body,
        ?Connector $connector = null,
    ): ResponseOfThankYouPageResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/form/{id}/thankYouPage.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfThankYouPageResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
