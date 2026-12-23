<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfVoidErrors, ResponseOfVoidWarnings};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfVoid extends DTO
{
    #[Required]
    public ResponseOfVoidErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfVoidWarnings $warnings;
}
