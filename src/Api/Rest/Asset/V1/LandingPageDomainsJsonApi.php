<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfLandingPageDomains;
use \MarketoSDK\Query\Rest\Asset\V1\LandingPageDomainsJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class LandingPageDomainsJsonApi extends MarketoSDK
{
    public static function get(
        ?Get $query = null,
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
