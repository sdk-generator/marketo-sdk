<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfCustomObjectErrors, ResponseOfCustomObjectResult, ResponseOfCustomObjectWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfCustomObject extends DTO
{
    #[Required]
    public ResponseOfCustomObjectErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfCustomObjectResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfCustomObjectWarnings $warnings;
}
