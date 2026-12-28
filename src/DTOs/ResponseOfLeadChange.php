<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, LeadChangeArray, WarningArray};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfLeadChange extends DTO
{
    #[Required]
    public ErrorArray $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public LeadChangeArray $result;

    #[Required]
    public bool $success;

    #[Required]
    public WarningArray $warnings;
}
