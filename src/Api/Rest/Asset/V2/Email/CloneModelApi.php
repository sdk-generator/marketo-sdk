<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V2\Email;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CloneAssetRequest, EmailNewResponse, ErrorResponse};
use \MarketoSDK\Headers\Rest\Asset\V2\Email\CloneModel\Post as CloneModelPost;
use \MarketoSDK\Query\Rest\Asset\V2\Email\CloneModel\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CloneModelApi extends MarketoSDK
{
    public static function post(
        Post $query,
        CloneAssetRequest $body,
        CloneModelPost $headers = new CloneModelPost(),
        ?Connector $connector = null,
    ): EmailNewResponse|ErrorResponse|null {
        /** @var EmailNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/email/clone',
            query: $query,
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => EmailNewResponse::class, 'default' => ErrorResponse::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
