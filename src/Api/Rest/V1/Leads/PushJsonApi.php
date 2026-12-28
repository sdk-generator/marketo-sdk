<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Leads;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{PushLeadToMarketoRequest, ResponseOfPushLeadToMarketo};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class PushJsonApi extends MarketoSDK
{
    public static function post(
        PushLeadToMarketoRequest $body,
        ?Connector $connector = null,
    ): ResponseOfPushLeadToMarketo {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/leads/push.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfPushLeadToMarketo::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
