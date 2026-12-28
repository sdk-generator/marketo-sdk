<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Form\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfFormUsedByResponse;
use \MarketoSDK\Path\Rest\Asset\V1\Form\ById\UsedByJson;
use \MarketoSDK\Query\Rest\Asset\V1\Form\ById\UsedByJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class UsedByJsonApi extends MarketoSDK
{
    public static function getById(
        UsedByJson $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfFormUsedByResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/form/{id}/usedBy.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfFormUsedByResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
