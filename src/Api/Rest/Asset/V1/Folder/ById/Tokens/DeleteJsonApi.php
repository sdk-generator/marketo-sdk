<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Folder\ById\Tokens;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{DeleteTokenRequest, ResponseOfIdResponse};
use \MarketoSDK\Path\Rest\Asset\V1\Folder\ById\Tokens\DeleteJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DeleteJsonApi extends MarketoSDK
{
    public static function postById(
        DeleteJson $path,
        DeleteTokenRequest $body,
        ?Connector $connector = null,
    ): ResponseOfIdResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/folder/{id}/tokens/delete.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfIdResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
