<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Email\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CloneEmailRequest, ResponseOfEmailResponse};
use \MarketoSDK\Path\Rest\Asset\V1\Email\ById\CloneJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CloneJsonApi extends MarketoSDK
{
    public static function postById(
        CloneJson $path,
        CloneEmailRequest $body,
        ?Connector $connector = null,
    ): ResponseOfEmailResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/email/{id}/clone.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfEmailResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
