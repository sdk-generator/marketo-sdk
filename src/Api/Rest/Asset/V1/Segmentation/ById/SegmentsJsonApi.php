<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Segmentation\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfSegmentsResponse;
use \MarketoSDK\Path\Rest\Asset\V1\Segmentation\ById\SegmentsJson;
use \MarketoSDK\Query\Rest\Asset\V1\Segmentation\ById\SegmentsJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SegmentsJsonApi extends MarketoSDK
{
    public static function getById(
        SegmentsJson $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfSegmentsResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/segmentation/{id}/segments.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfSegmentsResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
