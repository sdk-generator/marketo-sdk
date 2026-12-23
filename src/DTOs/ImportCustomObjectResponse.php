<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ImportCustomObjectResponse extends DTO
{
    #[Required, Format('int32')]
    public int $batchId;

    public string $importTime;

    public string $message;

    #[Format('int32')]
    public int $numOfObjectsProcessed;

    #[Format('int32')]
    public int $numOfRowsFailed;

    #[Format('int32')]
    public int $numOfRowsWithWarning;

    #[Required]
    public string $objectApiName;

    #[Required]
    public string $operation;

    #[Required]
    public string $status;
}
