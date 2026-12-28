<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, NamedAccountListArray, WarningArray};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfNamedAccountList extends DTO
{
    #[Required]
    public ErrorArray $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public NamedAccountListArray $result;

    #[Required]
    public bool $success;

    #[Required]
    public WarningArray $warnings;
}
