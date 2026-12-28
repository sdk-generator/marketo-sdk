<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V2\Fragment\ById;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ErrorResponse, FragmentNewResponse, UpdateFragmentRequest};
use \MarketoSDK\Headers\Rest\Asset\V2\Fragment\ById\Update\Post as UpdatePost;
use \MarketoSDK\Query\Rest\Asset\V2\Fragment\ById\Update\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class UpdateApi extends MarketoSDK
{
    public static function postById(
        string $id,
        Post $query,
        UpdateFragmentRequest|null $body = null,
        UpdatePost $headers = new UpdatePost(),
        ?Connector $connector = null,
    ): FragmentNewResponse|ErrorResponse|null {
        /** @var FragmentNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/fragment/{id}/update',
            path: new UriParams(['id' => $id]),
            query: $query,
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => FragmentNewResponse::class, 'default' => ErrorResponse::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
