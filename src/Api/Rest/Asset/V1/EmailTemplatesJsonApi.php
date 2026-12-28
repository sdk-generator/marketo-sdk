<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CreateEmailTemplateRequest, ResponseOfEmailTemplateResponse};
use \MarketoSDK\Query\Rest\Asset\V1\EmailTemplatesJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class EmailTemplatesJsonApi extends MarketoSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfEmailTemplateResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/emailTemplates.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfEmailTemplateResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        CreateEmailTemplateRequest $body,
        ?Connector $connector = null,
    ): ResponseOfEmailTemplateResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/emailTemplates.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfEmailTemplateResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
