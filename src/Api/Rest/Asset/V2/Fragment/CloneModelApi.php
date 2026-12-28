<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V2\Fragment;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CloneAssetRequest, ErrorResponse, FragmentNewResponse};
use \MarketoSDK\Headers\Rest\Asset\V2\Fragment\CloneModel\Post as CloneModelPost;
use \MarketoSDK\Query\Rest\Asset\V2\Fragment\CloneModel\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CloneModelApi extends MarketoSDK
{
    public static function post(
        Post $query,
        CloneAssetRequest $body,
        CloneModelPost $headers = new CloneModelPost(),
        ?Connector $connector = null,
    ): FragmentNewResponse|ErrorResponse|null {
        /** @var FragmentNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/fragment/clone',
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
