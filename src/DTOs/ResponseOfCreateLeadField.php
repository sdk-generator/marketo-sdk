<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfCreateLeadFieldErrors, ResponseOfCreateLeadFieldResult, ResponseOfCreateLeadFieldWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfCreateLeadField extends DTO
{
    #[Required]
    public ResponseOfCreateLeadFieldErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfCreateLeadFieldResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfCreateLeadFieldWarnings $warnings;
}
