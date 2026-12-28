<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Email\ById\Content;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfIdResponse, UpdateEmailComponentContentRequest};
use \MarketoSDK\Path\Rest\Asset\V1\Email\ById\Content\HtmlIdJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class HtmlIdJsonApi extends MarketoSDK
{
    public static function postById(
        HtmlIdJson $path,
        UpdateEmailComponentContentRequest $body,
        ?Connector $connector = null,
    ): ResponseOfIdResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/email/{id}/content/{htmlId}.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfIdResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
