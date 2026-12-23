<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{EmailFilterResponse, ErrorResponse};
use \MarketoSDK\Headers\FilterContentUsingGETEmailHeaders;
use \MarketoSDK\Query\FilterContentUsingGETEmailQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV2EmailFilterApi extends MarketoSDK
{
    public static function get(
        FilterContentUsingGETEmailQuery $query,
        FilterContentUsingGETEmailHeaders $headers = new FilterContentUsingGETEmailHeaders(),
        ?Connector $connector = null,
    ): EmailFilterResponse|ErrorResponse|null {
        /** @var EmailFilterResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/rest/asset/v2/email/filter',
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => EmailFilterResponse::class, 'default' => ErrorResponse::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
