<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V2\Email;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{EmailFilterResponse, ErrorResponse};
use \MarketoSDK\Headers\Rest\Asset\V2\Email\Filter\Get as FilterGet;
use \MarketoSDK\Query\Rest\Asset\V2\Email\Filter\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class FilterApi extends MarketoSDK
{
    public static function get(
        Get $query,
        FilterGet $headers = new FilterGet(),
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
