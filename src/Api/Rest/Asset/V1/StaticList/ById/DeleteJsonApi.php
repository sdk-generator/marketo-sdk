<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\StaticList\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfIdResponse;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class DeleteJsonApi extends MarketoSDK
{
    public static function postById(
        int $id,
        ?Connector $connector = null,
    ): ResponseOfIdResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/staticList/{id}/delete.json',
            path: new UriParams(['id' => $id]),
            auth: [],
            responses: [200 => ResponseOfIdResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
