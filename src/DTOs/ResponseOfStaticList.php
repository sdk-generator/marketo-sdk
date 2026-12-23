<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfStaticListErrors, ResponseOfStaticListResult, ResponseOfStaticListWarnings};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfStaticList extends DTO
{
    #[Required]
    public ResponseOfStaticListErrors $errors;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfStaticListResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfStaticListWarnings $warnings;
}
