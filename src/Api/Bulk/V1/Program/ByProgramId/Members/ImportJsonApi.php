<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Bulk\V1\Program\ByProgramId\Members;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfImportProgramMemberResponse;
use \MarketoSDK\DTOs\Bulk\V1\Program\ByProgramId\Members\ImportJson\Post as ImportJsonPost;
use \MarketoSDK\Query\Bulk\V1\Program\ByProgramId\Members\ImportJson\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ImportJsonApi extends MarketoSDK
{
    public static function postByProgramId(
        string $programId,
        Post $query,
        ImportJsonPost $body,
        ?Connector $connector = null,
    ): ResponseOfImportProgramMemberResponse {
        return self::call(
            method: Methods::POST,
            uri: '/bulk/v1/program/{programId}/members/import.json',
            path: new UriParams(['programId' => $programId]),
            query: $query,
            body: $body,
            contentType: 'multipart/form-data',
            auth: [],
            responses: [200 => ResponseOfImportProgramMemberResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
