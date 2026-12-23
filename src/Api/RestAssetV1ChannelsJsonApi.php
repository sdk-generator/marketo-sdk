<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfChannelResponse;
use \MarketoSDK\Query\MaxReturnOffsetQueryfd1d1da7;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1ChannelsJsonApi extends MarketoSDK
{
    public static function get(
        ?MaxReturnOffsetQueryfd1d1da7 $query = null,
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
