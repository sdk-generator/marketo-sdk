<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\SmartList\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfAutoSuggestValue;
use \MarketoSDK\Query\Rest\Asset\V1\SmartList\ById\AutoSuggestJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class AutoSuggestJsonApi extends MarketoSDK
{
    public static function getById(
        int $id,
        Get $query,
        ?Connector $connector = null,
    ): ResponseOfAutoSuggestValue {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/smartList/{id}/autoSuggest.json',
            path: new UriParams(['id' => $id]),
            query: $query,
            auth: [],
            responses: [200 => ResponseOfAutoSuggestValue::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
