<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfProgramsErrors, ResponseOfProgramsResult, ResponseOfProgramsWarnings};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfPrograms extends DTO
{
    #[Required]
    public ResponseOfProgramsErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfProgramsResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfProgramsWarnings $warnings;
}
