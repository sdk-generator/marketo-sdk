<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V2\Emailtemplate\ById;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{DeleteResponse, ErrorResponse};
use \MarketoSDK\Headers\Rest\Asset\V2\Emailtemplate\ById\Delete\Post as DeletePost;
use \MarketoSDK\Query\Rest\Asset\V2\Emailtemplate\ById\Delete\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class DeleteApi extends MarketoSDK
{
    public static function postById(
        string $id,
        Post $query,
        DeletePost $headers = new DeletePost(),
        ?Connector $connector = null,
    ): DeleteResponse|ErrorResponse|null {
        /** @var DeleteResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/emailtemplate/{id}/delete',
            path: new UriParams(['id' => $id]),
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => DeleteResponse::class, 'default' => ErrorResponse::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
