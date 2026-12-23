<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CreateLpTemplateRequest, ResponseOfLpTemplateResponse};
use \MarketoSDK\Query\GetLandingPageTemplatesUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1LandingPageTemplatesJsonApi extends MarketoSDK
{
    public static function get(
        ?GetLandingPageTemplatesUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfLpTemplateResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/landingPageTemplates.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfLpTemplateResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        CreateLpTemplateRequest $body,
        ?Connector $connector = null,
    ): ResponseOfLpTemplateResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/landingPageTemplates.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfLpTemplateResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
