<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, WarningArray};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseWithoutResult extends DTO
{
    public ErrorArray $errors;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public bool $success;

    public WarningArray $warnings;
}
