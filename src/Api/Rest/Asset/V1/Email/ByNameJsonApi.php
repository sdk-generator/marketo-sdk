<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Email;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfEmailResponse;
use \MarketoSDK\Query\Rest\Asset\V1\Email\ByNameJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ByNameJsonApi extends MarketoSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): ResponseOfEmailResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/email/byName.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfEmailResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
