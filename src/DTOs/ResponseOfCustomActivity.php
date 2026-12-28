<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{CustomActivityArray, ErrorArray, WarningArray};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfCustomActivity extends DTO
{
    #[Required]
    public ErrorArray $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public CustomActivityArray $result;

    #[Required]
    public bool $success;

    #[Required]
    public WarningArray $warnings;
}
