<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\SmartList;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfSmartListResponseWithRules;
use \MarketoSDK\Query\Rest\Asset\V1\SmartList\IdJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class IdJsonApi extends MarketoSDK
{
    public static function get(
        int $id,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfSmartListResponseWithRules {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/smartList/{id}.json',
            path: new UriParams(['id' => $id]),
            query: $query,
            auth: [],
            responses: [200 => ResponseOfSmartListResponseWithRules::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
