<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Snippet\ById;

use \UnexpectedValueException;
use \stdClass;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\Path\Rest\Asset\V1\Snippet\ById\DynamicContentJson;
use \MarketoSDK\Query\Rest\Asset\V1\Snippet\ById\DynamicContentJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DynamicContentJsonApi extends MarketoSDK
{
    public static function getById(
        DynamicContentJson $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/snippet/{id}/dynamicContent.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
