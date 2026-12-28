<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, ObjectLinkableObjectArray, WarningArray};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfObjectLinkableObject extends DTO
{
    #[Required]
    public ErrorArray $errors;

    #[Required]
    public string $requestId;

    #[Required]
    public ObjectLinkableObjectArray $result;

    #[Required]
    public bool $success;

    #[Required]
    public WarningArray $warnings;
}
