<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfLeadFieldErrors, ResponseOfLeadFieldResult, ResponseOfLeadFieldWarnings};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfLeadField extends DTO
{
    #[Required]
    public ResponseOfLeadFieldErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfLeadFieldResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfLeadFieldWarnings $warnings;
}
