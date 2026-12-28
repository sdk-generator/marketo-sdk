<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{CompanyResponseArray, ErrorArray, WarningArray};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfCompany extends DTO
{
    #[Required]
    public ErrorArray $errors;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public CompanyResponseArray $result;

    #[Required]
    public bool $success;

    #[Required]
    public WarningArray $warnings;
}
