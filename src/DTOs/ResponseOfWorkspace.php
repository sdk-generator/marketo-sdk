<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ResponseOfWorkspaceErrors;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ResponseOfWorkspace extends DTO
{
    public string $createdAt;

    #[Required]
    public string $currencyInfo;

    #[Required]
    public string $description;

    public ResponseOfWorkspaceErrors $errors;

    #[Required, Format('int32')]
    public int $globalViz;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public string $name;

    #[Required]
    public string $status;

    public string $updatedAt;
}
