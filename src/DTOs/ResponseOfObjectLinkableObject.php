<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfObjectLinkableObjectErrors, ResponseOfObjectLinkableObjectResult, ResponseOfObjectLinkableObjectWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfObjectLinkableObject extends DTO
{
    #[Required]
    public ResponseOfObjectLinkableObjectErrors $errors;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfObjectLinkableObjectResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfObjectLinkableObjectWarnings $warnings;
}
