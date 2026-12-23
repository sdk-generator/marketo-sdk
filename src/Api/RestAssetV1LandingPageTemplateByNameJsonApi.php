<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfLpTemplateResponse;
use \MarketoSDK\Query\GetLandingPageTemplateByNameUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1LandingPageTemplateByNameJsonApi extends MarketoSDK
{
    public static function get(
        GetLandingPageTemplateByNameUsingGETQuery $query,
        ?Connector $connector = null,
    ): ResponseOfLpTemplateResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/landingPageTemplate/byName.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfLpTemplateResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
