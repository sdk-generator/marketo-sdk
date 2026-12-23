<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfLpFormResponse;
use \MarketoSDK\Query\GetLpFormByNameUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1FormByNameJsonApi extends MarketoSDK
{
    public static function get(
        GetLpFormByNameUsingGETQuery $query,
        ?Connector $connector = null,
    ): ResponseOfLpFormResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/form/byName.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfLpFormResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
