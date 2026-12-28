<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V2\Emailtemplate\Bulk;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{BulkDeleteRequest, DeleteResponse, ErrorResponse};
use \MarketoSDK\Headers\Rest\Asset\V2\Emailtemplate\Bulk\Delete\Post as DeletePost;
use \MarketoSDK\Query\Rest\Asset\V2\Emailtemplate\Bulk\Delete\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DeleteApi extends MarketoSDK
{
    public static function post(
        Post $query,
        BulkDeleteRequest $body,
        DeletePost $headers = new DeletePost(),
        ?Connector $connector = null,
    ): DeleteResponse|ErrorResponse|null {
        /** @var DeleteResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/emailtemplate/bulk/delete',
            query: $query,
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => DeleteResponse::class, 'default' => ErrorResponse::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
