<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Snippet\ById\DynamicContent;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfIdResponse, UpdateSnippetDynamicContentRequest};
use \MarketoSDK\Path\Rest\Asset\V1\Snippet\ById\DynamicContent\SegmentIdJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SegmentIdJsonApi extends MarketoSDK
{
    public static function postById(
        SegmentIdJson $path,
        UpdateSnippetDynamicContentRequest $body,
        ?Connector $connector = null,
    ): ResponseOfIdResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/snippet/{id}/dynamicContent/{segmentId}.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfIdResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
