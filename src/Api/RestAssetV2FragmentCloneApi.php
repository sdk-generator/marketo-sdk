<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CloneAssetRequest, ErrorResponse, FragmentNewResponse};
use \MarketoSDK\Headers\CloneContentUsingPOSTFragmentHeaders;
use \MarketoSDK\Query\AccessTokenQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV2FragmentCloneApi extends MarketoSDK
{
    public static function post(
        AccessTokenQuery $query,
        CloneAssetRequest $body,
        CloneContentUsingPOSTFragmentHeaders $headers = new CloneContentUsingPOSTFragmentHeaders(),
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
