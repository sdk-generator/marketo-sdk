<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\EmailTemplate;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfEmailTemplateResponse;
use \MarketoSDK\Query\Rest\Asset\V1\EmailTemplate\ByNameJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ByNameJsonApi extends MarketoSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): ResponseOfEmailTemplateResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/emailTemplate/byName.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfEmailTemplateResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
