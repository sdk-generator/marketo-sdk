<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfCustomActivityType;
use \MarketoSDK\Query\DescribeCustomActivityTypeUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RestV1ActivitiesExternalTypeDescribeJsonApi extends MarketoSDK
{
    public static function getByApiName(
        string $apiName,
        ?DescribeCustomActivityTypeUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfCustomActivityType {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/activities/external/type/{apiName}/describe.json',
            path: new UriParams(['apiName' => $apiName]),
            query: $query,
            auth: [],
            responses: [200 => ResponseOfCustomActivityType::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
