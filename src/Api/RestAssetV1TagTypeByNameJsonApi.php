<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfTagResponse;
use \MarketoSDK\Query\GetTagByNameUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1TagTypeByNameJsonApi extends MarketoSDK
{
    public static function get(
        GetTagByNameUsingGETQuery $query,
        ?Connector $connector = null,
    ): ResponseOfTagResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/tagType/byName.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfTagResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
