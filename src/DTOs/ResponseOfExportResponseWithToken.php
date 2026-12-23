<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfExportResponseWithTokenErrors, ResponseOfExportResponseWithTokenResult,
    ResponseOfExportResponseWithTokenWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfExportResponseWithToken extends DTO
{
    #[Required]
    public ResponseOfExportResponseWithTokenErrors $errors;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfExportResponseWithTokenResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfExportResponseWithTokenWarnings $warnings;
}
