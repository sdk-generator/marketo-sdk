<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfLpTemplateResponse, UpdateLpTemplateRequest};
use \MarketoSDK\Path\IdPathdb55e3c2;
use \MarketoSDK\Query\GetLandingPageTemplateByIdUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1LandingPageTemplateIdJsonApi extends MarketoSDK
{
    public static function get(
        IdPathdb55e3c2 $path,
        ?GetLandingPageTemplateByIdUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfLpTemplateResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/landingPageTemplate/{id}.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfLpTemplateResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        IdPathdb55e3c2 $path,
        UpdateLpTemplateRequest $body,
        ?Connector $connector = null,
    ): ResponseOfLpTemplateResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/landingPageTemplate/{id}.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfLpTemplateResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
