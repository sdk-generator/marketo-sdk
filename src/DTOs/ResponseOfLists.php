<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfListsErrors, ResponseOfListsResult, ResponseOfListsWarnings};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfLists extends DTO
{
    #[Required]
    public ResponseOfListsErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfListsResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfListsWarnings $warnings;
}
