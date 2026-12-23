<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseWithoutResultErrors, ResponseWithoutResultWarnings};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseWithoutResult extends DTO
{
    public ResponseWithoutResultErrors $errors;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public bool $success;

    public ResponseWithoutResultWarnings $warnings;
}
