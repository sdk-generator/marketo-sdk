<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V2\Emailtemplate;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{EmailTemplateFilterResponse, ErrorResponse};
use \MarketoSDK\Headers\Rest\Asset\V2\Emailtemplate\Filter\Get as FilterGet;
use \MarketoSDK\Query\Rest\Asset\V2\Emailtemplate\Filter\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class FilterApi extends MarketoSDK
{
    public static function get(
        Get $query,
        FilterGet $headers = new FilterGet(),
        ?Connector $connector = null,
    ): EmailTemplateFilterResponse|ErrorResponse|null {
        /** @var EmailTemplateFilterResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/rest/asset/v2/emailtemplate/filter',
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => EmailTemplateFilterResponse::class, 'default' => ErrorResponse::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
