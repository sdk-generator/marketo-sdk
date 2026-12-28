<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Email\ById\Content;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfEmailModuleResponse;
use \MarketoSDK\Path\Rest\Asset\V1\Email\ById\Content\RearrangeJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RearrangeJsonApi extends MarketoSDK
{
    public static function postById(
        RearrangeJson $path,
        string|null $body = null,
        ?Connector $connector = null,
    ): ResponseOfEmailModuleResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/email/{id}/content/rearrange.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfEmailModuleResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
