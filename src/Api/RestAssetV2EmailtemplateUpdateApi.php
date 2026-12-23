<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{EmailTemplateNewResponse, ErrorResponse, UpdateEmailTemplateRequest};
use \MarketoSDK\Headers\UpdateContentUsingPOSTEmailtemplateHeaders;
use \MarketoSDK\Query\AccessTokenQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RestAssetV2EmailtemplateUpdateApi extends MarketoSDK
{
    public static function postById(
        string $id,
        AccessTokenQuery $query,
        UpdateEmailTemplateRequest|null $body = null,
        UpdateContentUsingPOSTEmailtemplateHeaders $headers = new UpdateContentUsingPOSTEmailtemplateHeaders(),
        ?Connector $connector = null,
    ): EmailTemplateNewResponse|ErrorResponse|null {
        /** @var EmailTemplateNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/emailtemplate/{id}/update',
            path: new UriParams(['id' => $id]),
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
}
