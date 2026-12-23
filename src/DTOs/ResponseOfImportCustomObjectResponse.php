<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfImportCustomObjectResponseErrors, ResponseOfImportCustomObjectResponseResult,
    ResponseOfImportCustomObjectResponseWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfImportCustomObjectResponse extends DTO
{
    #[Required]
    public ResponseOfImportCustomObjectResponseErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfImportCustomObjectResponseResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfImportCustomObjectResponseWarnings $warnings;
}
