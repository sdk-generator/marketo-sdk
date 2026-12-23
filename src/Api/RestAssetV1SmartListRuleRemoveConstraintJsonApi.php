<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTO\{RemoveSmartListRuleConstraintUsingPOSTBody, ResponseOfSmartListResponseWithRules};
use \MarketoSDK\Path\IdRuleIdPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1SmartListRuleRemoveConstraintJsonApi extends MarketoSDK
{
    public static function postByIdAndRuleId(
        IdRuleIdPath $path,
        RemoveSmartListRuleConstraintUsingPOSTBody $body,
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
