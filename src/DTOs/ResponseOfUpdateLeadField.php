<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfUpdateLeadFieldErrors, ResponseOfUpdateLeadFieldResult, ResponseOfUpdateLeadFieldWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfUpdateLeadField extends DTO
{
    #[Required]
    public ResponseOfUpdateLeadFieldErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfUpdateLeadFieldResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfUpdateLeadFieldWarnings $warnings;
}
