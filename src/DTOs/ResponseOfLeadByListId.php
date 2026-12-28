<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, LeadArray, WarningArray};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfLeadByListId extends DTO
{
    #[Required]
    public ErrorArray $errors;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public LeadArray $result;

    #[Required]
    public bool $success;

    #[Required]
    public WarningArray $warnings;
}
