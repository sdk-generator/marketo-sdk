<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Form;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfFieldsMetaDataResponse;
use \MarketoSDK\Query\Rest\Asset\V1\Form\ProgramMemberFieldsJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ProgramMemberFieldsJsonApi extends MarketoSDK
{
    public static function get(
        ?Get $query = null,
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
