<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfLeadByListIdErrors, ResponseOfLeadByListIdResult, ResponseOfLeadByListIdWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfLeadByListId extends DTO
{
    #[Required]
    public ResponseOfLeadByListIdErrors $errors;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfLeadByListIdResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfLeadByListIdWarnings $warnings;
}
