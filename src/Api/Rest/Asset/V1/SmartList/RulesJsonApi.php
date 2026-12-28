<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\SmartList;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfSmartListRuleType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RulesJsonApi extends MarketoSDK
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
}
