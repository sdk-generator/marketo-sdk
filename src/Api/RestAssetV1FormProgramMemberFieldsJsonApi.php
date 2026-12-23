<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfFieldsMetaDataResponse;
use \MarketoSDK\Query\MaxReturnOffsetQueryc2c3a214;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1FormProgramMemberFieldsJsonApi extends MarketoSDK
{
    public static function get(
        ?MaxReturnOffsetQueryc2c3a214 $query = null,
        ?Connector $connector = null,
    ): ResponseOfFieldsMetaDataResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/form/programMemberFields.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfFieldsMetaDataResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
