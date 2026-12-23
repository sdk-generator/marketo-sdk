<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfSegmentationResponse;
use \MarketoSDK\Query\GetSegmentationUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1SegmentationJsonApi extends MarketoSDK
{
    public static function get(
        ?GetSegmentationUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfSegmentationResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/segmentation.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfSegmentationResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
