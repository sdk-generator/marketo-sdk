<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfSmartListResponseWithRules;
use \MarketoSDK\DTOs\Rest\Asset\V1\SmartList\ById\Rule\ByRuleId\RemoveConstraintJson\Post;
use \MarketoSDK\Path\IdRuleIdPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1SmartListRuleRemoveConstraintJsonApi extends MarketoSDK
{
    public static function postByIdAndRuleId(
        IdRuleIdPath $path,
        Post $body,
        ?Connector $connector = null,
    ): ResponseOfSmartListResponseWithRules {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/smartList/{id}/rule/{ruleId}/removeConstraint.json',
            path: $path,
            body: $body,
            contentType: 'application/x-www-form-urlencoded',
            auth: [],
            responses: [200 => ResponseOfSmartListResponseWithRules::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
