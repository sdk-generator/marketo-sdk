<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfAutoSuggestValue;
use \MarketoSDK\Path\IdPatha367d127;
use \MarketoSDK\Query\OptionTypeIdPrimaryAttributeValueRuleTypeIdQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1SmartCampaignAutoSuggestJsonApi extends MarketoSDK
{
    public static function getById(
        IdPatha367d127 $path,
        OptionTypeIdPrimaryAttributeValueRuleTypeIdQuery $query,
        ?Connector $connector = null,
    ): ResponseOfAutoSuggestValue {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/smartCampaign/{id}/autoSuggest.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfAutoSuggestValue::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
