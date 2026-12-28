<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\SmartCampaign\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfAutoSuggestValue;
use \MarketoSDK\Path\Rest\Asset\V1\SmartCampaign\ById\AutoSuggestJson;
use \MarketoSDK\Query\Rest\Asset\V1\SmartCampaign\ById\AutoSuggestJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AutoSuggestJsonApi extends MarketoSDK
{
    public static function getById(
        AutoSuggestJson $path,
        Get $query,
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
