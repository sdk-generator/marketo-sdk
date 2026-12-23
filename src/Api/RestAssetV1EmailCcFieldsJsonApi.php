<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfEmailCCFieldsResponse;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1EmailCcFieldsJsonApi extends MarketoSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ResponseOfEmailCCFieldsResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/email/ccFields.json',
            auth: [],
            responses: [200 => ResponseOfEmailCCFieldsResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
