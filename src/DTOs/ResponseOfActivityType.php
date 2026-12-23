<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfActivityTypeErrors, ResponseOfActivityTypeResult, ResponseOfActivityTypeWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfActivityType extends DTO
{
    #[Required]
    public ResponseOfActivityTypeErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfActivityTypeResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfActivityTypeWarnings $warnings;
}
