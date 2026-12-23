<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfLeadErrors, ResponseOfLeadResult, ResponseOfLeadWarnings};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfLead extends DTO
{
    #[Required]
    public ResponseOfLeadErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfLeadResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfLeadWarnings $warnings;
}
