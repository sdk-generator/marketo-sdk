<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfExportResponseErrors, ResponseOfExportResponseResult, ResponseOfExportResponseWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfExportResponse extends DTO
{
    #[Required]
    public ResponseOfExportResponseErrors $errors;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfExportResponseResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfExportResponseWarnings $warnings;
}
