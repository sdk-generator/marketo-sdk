<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfImportLeadResponseErrors, ResponseOfImportLeadResponseResult, ResponseOfImportLeadResponseWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfImportLeadResponse extends DTO
{
    #[Required]
    public ResponseOfImportLeadResponseErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfImportLeadResponseResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfImportLeadResponseWarnings $warnings;
}
