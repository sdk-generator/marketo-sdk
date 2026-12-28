<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, Strings, WarningArray};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfCustomObjectTypeFieldDataTypes extends DTO
{
    #[Required]
    public ErrorArray $errors;

    #[Required]
    public string $requestId;

    #[Required]
    public Strings $result;

    #[Required]
    public bool $success;

    #[Required]
    public WarningArray $warnings;
}
