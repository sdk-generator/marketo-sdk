<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfCustomActivityTypeErrors, ResponseOfCustomActivityTypeResult, ResponseOfCustomActivityTypeWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfCustomActivityType extends DTO
{
    #[Required]
    public ResponseOfCustomActivityTypeErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfCustomActivityTypeResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfCustomActivityTypeWarnings $warnings;
}
