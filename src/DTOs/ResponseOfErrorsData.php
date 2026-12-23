<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfErrorsDataErrors, ResponseOfErrorsDataResult, ResponseOfErrorsDataWarnings};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfErrorsData extends DTO
{
    #[Required]
    public ResponseOfErrorsDataErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfErrorsDataResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfErrorsDataWarnings $warnings;
}
