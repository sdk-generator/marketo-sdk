<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\SmartList\ById\Rule\ByRuleId;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfIdResponse;
use \MarketoSDK\Path\Rest\Asset\V1\SmartList\ById\Rule\ByRuleId\DeleteJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DeleteJsonApi extends MarketoSDK
{
    public static function postByIdAndRuleId(
        DeleteJson $path,
        ?Connector $connector = null,
    ): ResponseOfIdResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/smartList/{id}/rule/{ruleId}/delete.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfIdResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
