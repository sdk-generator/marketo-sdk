<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V2\Fragment;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ErrorResponse, FragmentFilterResponse};
use \MarketoSDK\Headers\Rest\Asset\V2\Fragment\Filter\Get as FilterGet;
use \MarketoSDK\Query\Rest\Asset\V2\Fragment\Filter\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class FilterApi extends MarketoSDK
{
    public static function get(
        Get $query,
        FilterGet $headers = new FilterGet(),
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
