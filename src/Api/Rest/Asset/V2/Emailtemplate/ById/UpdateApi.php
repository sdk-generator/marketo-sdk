<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V2\Emailtemplate\ById;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{EmailTemplateNewResponse, ErrorResponse, UpdateEmailTemplateRequest};
use \MarketoSDK\Headers\Rest\Asset\V2\Emailtemplate\ById\Update\Post as UpdatePost;
use \MarketoSDK\Query\Rest\Asset\V2\Emailtemplate\ById\Update\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class UpdateApi extends MarketoSDK
{
    public static function postById(
        string $id,
        Post $query,
        UpdateEmailTemplateRequest|null $body = null,
        UpdatePost $headers = new UpdatePost(),
        ?Connector $connector = null,
    ): EmailTemplateNewResponse|ErrorResponse|null {
        /** @var EmailTemplateNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/emailtemplate/{id}/update',
            path: new UriParams(['id' => $id]),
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
