<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfNamedAccountErrors, ResponseOfNamedAccountResult, ResponseOfNamedAccountWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfNamedAccount extends DTO
{
    #[Required]
    public ResponseOfNamedAccountErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfNamedAccountResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfNamedAccountWarnings $warnings;
}
