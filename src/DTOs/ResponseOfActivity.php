<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfActivityErrors, ResponseOfActivityResult, ResponseOfActivityWarnings};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfActivity extends DTO
{
    #[Required]
    public ResponseOfActivityErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfActivityResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfActivityWarnings $warnings;
}
