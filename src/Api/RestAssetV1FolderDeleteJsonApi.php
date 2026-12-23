<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTO\{DeleteFolderUsingPOSTBody, ResponseOfIdResponse};
use \MarketoSDK\Path\IdPath161eaa91;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1FolderDeleteJsonApi extends MarketoSDK
{
    public static function postById(
        IdPath161eaa91 $path,
        DeleteFolderUsingPOSTBody $body,
        ?Connector $connector = null,
    ): ResponseOfIdResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/folder/{id}/delete.json',
            path: $path,
            body: $body,
            contentType: 'application/x-www-form-urlencoded',
            auth: [],
            responses: [200 => ResponseOfIdResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
