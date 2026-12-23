<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \MarketoSDK\Collections\{ResponseOfFieldsMetaDataResponseErrors, ResponseOfFieldsMetaDataResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfFieldsMetaDataResponse extends DTO
{
    public ResponseOfFieldsMetaDataResponseErrors $errors;

    public string $requestId;

    public ResponseOfFieldsMetaDataResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
