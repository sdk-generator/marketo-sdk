<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfUsageDataErrors, ResponseOfUsageDataResult, ResponseOfUsageDataWarnings};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfUsageData extends DTO
{
    #[Required]
    public ResponseOfUsageDataErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfUsageDataResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfUsageDataWarnings $warnings;
}
