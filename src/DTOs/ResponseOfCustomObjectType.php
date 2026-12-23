<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{NullableMixeds, ResponseOfCustomObjectTypeErrors, ResponseOfCustomObjectTypeWarnings};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfCustomObjectType extends DTO
{
    #[Required]
    public ResponseOfCustomObjectTypeErrors $errors;

    #[Required]
    public string $requestId;

    #[Required]
    public NullableMixeds $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfCustomObjectTypeWarnings $warnings;
}
