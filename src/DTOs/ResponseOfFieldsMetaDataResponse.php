<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, FieldsMetaDataResponseArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfFieldsMetaDataResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public FieldsMetaDataResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
