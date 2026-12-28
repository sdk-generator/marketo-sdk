<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Snippet\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfSnippetResponse;
use \MarketoSDK\Path\Rest\Asset\V1\Snippet\ById\ApproveDraftJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ApproveDraftJsonApi extends MarketoSDK
{
    public static function postById(
        ApproveDraftJson $path,
        ?Connector $connector = null,
    ): ResponseOfSnippetResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/snippet/{id}/approveDraft.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfSnippetResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
