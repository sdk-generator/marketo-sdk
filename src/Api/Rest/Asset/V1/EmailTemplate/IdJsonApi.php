<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\EmailTemplate;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfEmailTemplateResponse, UpdateEmailTemplateMetaDataRequest};
use \MarketoSDK\Path\Rest\Asset\V1\EmailTemplate\IdJson;
use \MarketoSDK\Query\Rest\Asset\V1\EmailTemplate\IdJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class IdJsonApi extends MarketoSDK
{
    public static function get(
        IdJson $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfEmailTemplateResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/emailTemplate/{id}.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfEmailTemplateResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        IdJson $path,
        UpdateEmailTemplateMetaDataRequest $body,
        ?Connector $connector = null,
    ): ResponseOfEmailTemplateResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/emailTemplate/{id}.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfEmailTemplateResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
