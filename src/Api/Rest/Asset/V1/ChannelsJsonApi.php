<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfChannelResponse;
use \MarketoSDK\Query\Rest\Asset\V1\ChannelsJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ChannelsJsonApi extends MarketoSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfChannelResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/channels.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfChannelResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
