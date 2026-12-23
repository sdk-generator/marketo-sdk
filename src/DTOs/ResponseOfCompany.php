<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfCompanyErrors, ResponseOfCompanyResult, ResponseOfCompanyWarnings};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfCompany extends DTO
{
    #[Required]
    public ResponseOfCompanyErrors $errors;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfCompanyResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfCompanyWarnings $warnings;
}
