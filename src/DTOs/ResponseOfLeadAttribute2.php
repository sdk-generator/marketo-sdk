<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfLeadAttribute2Errors, ResponseOfLeadAttribute2Result, ResponseOfLeadAttribute2Warnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfLeadAttribute2 extends DTO
{
    #[Required]
    public ResponseOfLeadAttribute2Errors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfLeadAttribute2Result $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfLeadAttribute2Warnings $warnings;
}
