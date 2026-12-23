<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfGetLandingPageFullContentResponse;
use \MarketoSDK\Path\IdPathcf310ea9;
use \MarketoSDK\Query\GetLandingPageFullContentUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1LandingPageFullContentJsonApi extends MarketoSDK
{
    public static function getById(
        IdPathcf310ea9 $path,
        ?GetLandingPageFullContentUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfGetLandingPageFullContentResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/landingPage/{id}/fullContent.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfGetLandingPageFullContentResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
