<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Activities;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CustomActivityRequest, ResponseOfCustomActivity};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ExternalJsonApi extends MarketoSDK
{
    public static function post(
        CustomActivityRequest $body,
        ?Connector $connector = null,
    ): ResponseOfCustomActivity {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/activities/external.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfCustomActivity::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
