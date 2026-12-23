<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ErrorResponse, FragmentFilterResponse};
use \MarketoSDK\Headers\FilterContentUsingGETFragmentHeaders;
use \MarketoSDK\Query\FilterContentUsingGETFragmentQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV2FragmentFilterApi extends MarketoSDK
{
    public static function get(
        FilterContentUsingGETFragmentQuery $query,
        FilterContentUsingGETFragmentHeaders $headers = new FilterContentUsingGETFragmentHeaders(),
        ?Connector $connector = null,
    ): FragmentFilterResponse|ErrorResponse|null {
        /** @var FragmentFilterResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/rest/asset/v2/fragment/filter',
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => FragmentFilterResponse::class, 'default' => ErrorResponse::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
