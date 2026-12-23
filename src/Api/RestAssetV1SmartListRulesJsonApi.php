<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfSmartListResponseWithRules, ResponseOfSmartListRuleType};
use \MarketoSDK\DTOs\Rest\Asset\V1\SmartList\ById\RulesJson\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RestAssetV1SmartListRulesJsonApi extends MarketoSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ResponseOfSmartListRuleType {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/smartList/rules.json',
            auth: [],
            responses: [200 => ResponseOfSmartListRuleType::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postById(
        int $id,
        Post $body,
        ?Connector $connector = null,
    ): ResponseOfSmartListResponseWithRules {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/smartList/{id}/rules.json',
            path: new UriParams(['id' => $id]),
            body: $body,
            contentType: 'application/x-www-form-urlencoded',
            auth: [],
            responses: [200 => ResponseOfSmartListResponseWithRules::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
