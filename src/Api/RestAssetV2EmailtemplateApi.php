<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CreateEmailTemplateV2Request, EmailTemplateNewResponse, ErrorResponse};
use \MarketoSDK\Headers\{CreateContentUsingPOSTEmailtemplateHeaders, GetContentUsingGETEmailtemplateHeaders};
use \MarketoSDK\Query\AccessTokenQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RestAssetV2EmailtemplateApi extends MarketoSDK
{
    public static function post(
        AccessTokenQuery $query,
        CreateEmailTemplateV2Request $body,
        CreateContentUsingPOSTEmailtemplateHeaders $headers = new CreateContentUsingPOSTEmailtemplateHeaders(),
        ?Connector $connector = null,
    ): EmailTemplateNewResponse|ErrorResponse|null {
        /** @var EmailTemplateNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/emailtemplate',
            query: $query,
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => EmailTemplateNewResponse::class, 'default' => ErrorResponse::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        string $id,
        AccessTokenQuery $query,
        GetContentUsingGETEmailtemplateHeaders $headers = new GetContentUsingGETEmailtemplateHeaders(),
        ?Connector $connector = null,
    ): EmailTemplateNewResponse|ErrorResponse|null {
        /** @var EmailTemplateNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/rest/asset/v2/emailtemplate/{id}',
            path: new UriParams(['id' => $id]),
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => EmailTemplateNewResponse::class, 'default' => ErrorResponse::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
