<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfObjectMetaDataErrors, ResponseOfObjectMetaDataResult, ResponseOfObjectMetaDataWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfObjectMetaData extends DTO
{
    #[Required]
    public ResponseOfObjectMetaDataErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfObjectMetaDataResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfObjectMetaDataWarnings $warnings;
}
