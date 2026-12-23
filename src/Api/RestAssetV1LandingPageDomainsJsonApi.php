<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfLandingPageDomains;
use \MarketoSDK\Query\GetLandingPageDomainsUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1LandingPageDomainsJsonApi extends MarketoSDK
{
    public static function get(
        ?GetLandingPageDomainsUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfLandingPageDomains {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/landingPageDomains.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfLandingPageDomains::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
