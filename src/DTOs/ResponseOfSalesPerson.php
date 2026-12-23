<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfSalesPersonErrors, ResponseOfSalesPersonResult, ResponseOfSalesPersonWarnings};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfSalesPerson extends DTO
{
    #[Required]
    public ResponseOfSalesPersonErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfSalesPersonResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfSalesPersonWarnings $warnings;
}
