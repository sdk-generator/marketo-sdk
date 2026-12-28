<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CreateLandingPageRedirectRuleRequest, ResponseOfLandingPageRedirectRules};
use \MarketoSDK\Query\Rest\Asset\V1\RedirectRulesJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RedirectRulesJsonApi extends MarketoSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfLandingPageRedirectRules {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/redirectRules.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfLandingPageRedirectRules::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        CreateLandingPageRedirectRuleRequest $body,
        ?Connector $connector = null,
    ): ResponseOfLandingPageRedirectRules {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/redirectRules.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfLandingPageRedirectRules::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
