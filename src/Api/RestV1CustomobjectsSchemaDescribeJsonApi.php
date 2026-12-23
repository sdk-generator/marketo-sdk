<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfObjectMetaData;
use \MarketoSDK\Query\DescribeCustomObjectTypeUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RestV1CustomobjectsSchemaDescribeJsonApi extends MarketoSDK
{
    public static function getByApiName(
        string $apiName,
        ?DescribeCustomObjectTypeUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfObjectMetaData {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/customobjects/schema/{apiName}/describe.json',
            path: new UriParams(['apiName' => $apiName]),
            query: $query,
            auth: [],
            responses: [200 => ResponseOfObjectMetaData::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
