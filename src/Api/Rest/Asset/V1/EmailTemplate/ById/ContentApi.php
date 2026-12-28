<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\EmailTemplate\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfEmailTemplateContentResponse;
use \MarketoSDK\Path\Rest\Asset\V1\EmailTemplate\ById\Content;
use \MarketoSDK\Query\Rest\Asset\V1\EmailTemplate\ById\Content\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ContentApi extends MarketoSDK
{
    public static function getById(
        Content $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfEmailTemplateContentResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/emailTemplate/{id}/content',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfEmailTemplateContentResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
