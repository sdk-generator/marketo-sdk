<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfLeadChangeErrors, ResponseOfLeadChangeResult, ResponseOfLeadChangeWarnings};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfLeadChange extends DTO
{
    #[Required]
    public ResponseOfLeadChangeErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfLeadChangeResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfLeadChangeWarnings $warnings;
}
