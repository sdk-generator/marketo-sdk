<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfObjectMetaData;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RestV1CustomobjectsDescribeJsonApi extends MarketoSDK
{
    public static function getByCustomObjectName(
        string $customObjectName,
        ?Connector $connector = null,
    ): ResponseOfObjectMetaData {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/customobjects/{customObjectName}/describe.json',
            path: new UriParams(['customObjectName' => $customObjectName]),
            auth: [],
            responses: [200 => ResponseOfObjectMetaData::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
