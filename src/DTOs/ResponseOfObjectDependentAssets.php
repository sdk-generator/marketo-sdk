<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfObjectDependentAssetsErrors, ResponseOfObjectDependentAssetsResult,
    ResponseOfObjectDependentAssetsWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfObjectDependentAssets extends DTO
{
    #[Required]
    public ResponseOfObjectDependentAssetsErrors $errors;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfObjectDependentAssetsResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfObjectDependentAssetsWarnings $warnings;
}
