<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{EmailTemplateFilterResponse, ErrorResponse};
use \MarketoSDK\Headers\FilterContentUsingGETEmailtemplateHeaders;
use \MarketoSDK\Query\FilterContentUsingGETEmailtemplateQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV2EmailtemplateFilterApi extends MarketoSDK
{
    public static function get(
        FilterContentUsingGETEmailtemplateQuery $query,
        FilterContentUsingGETEmailtemplateHeaders $headers = new FilterContentUsingGETEmailtemplateHeaders(),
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
