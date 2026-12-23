<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfSubmitFormErrors, ResponseOfSubmitFormResult, ResponseOfSubmitFormWarnings};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfSubmitForm extends DTO
{
    #[Required]
    public ResponseOfSubmitFormErrors $errors;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfSubmitFormResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfSubmitFormWarnings $warnings;
}
