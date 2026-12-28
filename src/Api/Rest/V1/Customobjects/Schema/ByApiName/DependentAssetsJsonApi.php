<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Customobjects\Schema\ByApiName;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfObjectDependentAssets;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class DependentAssetsJsonApi extends MarketoSDK
{
    public static function getByApiName(
        string $apiName,
        ?Connector $connector = null,
    ): ResponseOfObjectDependentAssets {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/customobjects/schema/{apiName}/dependentAssets.json',
            path: new UriParams(['apiName' => $apiName]),
            auth: [],
            responses: [200 => ResponseOfObjectDependentAssets::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
