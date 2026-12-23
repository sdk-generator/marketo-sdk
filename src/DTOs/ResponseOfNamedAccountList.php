<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfNamedAccountListErrors, ResponseOfNamedAccountListResult, ResponseOfNamedAccountListWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfNamedAccountList extends DTO
{
    #[Required]
    public ResponseOfNamedAccountListErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfNamedAccountListResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfNamedAccountListWarnings $warnings;
}
