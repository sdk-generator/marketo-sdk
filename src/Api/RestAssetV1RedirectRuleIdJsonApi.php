<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfLandingPageRedirectRules, UpdateLandingPageRedirectRuleRequest};
use \MarketoSDK\Path\IdPatha0bf73d6;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1RedirectRuleIdJsonApi extends MarketoSDK
{
    public static function get(
        IdPatha0bf73d6 $path,
        ?Connector $connector = null,
    ): ResponseOfLandingPageRedirectRules {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/redirectRule/{id}.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfLandingPageRedirectRules::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        IdPatha0bf73d6 $path,
        UpdateLandingPageRedirectRuleRequest $body,
        ?Connector $connector = null,
    ): ResponseOfLandingPageRedirectRules {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/redirectRule/{id}.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfLandingPageRedirectRules::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
