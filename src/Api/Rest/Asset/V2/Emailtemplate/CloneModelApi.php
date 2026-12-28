<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V2\Emailtemplate;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CloneAssetRequest, EmailTemplateNewResponse, ErrorResponse};
use \MarketoSDK\Headers\Rest\Asset\V2\Emailtemplate\CloneModel\Post as CloneModelPost;
use \MarketoSDK\Query\Rest\Asset\V2\Emailtemplate\CloneModel\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CloneModelApi extends MarketoSDK
{
    public static function post(
        Post $query,
        CloneAssetRequest $body,
        CloneModelPost $headers = new CloneModelPost(),
        ?Connector $connector = null,
    ): EmailTemplateNewResponse|ErrorResponse|null {
        /** @var EmailTemplateNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/emailtemplate/clone',
            query: $query,
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => EmailTemplateNewResponse::class, 'default' => ErrorResponse::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
