<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\EmailTemplate\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfIdResponse;
use \MarketoSDK\Path\Rest\Asset\V1\EmailTemplate\ById\DiscardDraftJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DiscardDraftJsonApi extends MarketoSDK
{
    public static function postById(
        DiscardDraftJson $path,
        ?Connector $connector = null,
    ): ResponseOfIdResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/emailTemplate/{id}/discardDraft.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfIdResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
