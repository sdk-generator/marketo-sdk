<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ImportLeadResponse extends DTO
{
    #[Required, Format('int32')]
    public int $batchId;

    public string $importId;

    public string $message;

    #[Required, Format('int32')]
    public int $numOfLeadsProcessed;

    #[Format('int32')]
    public int $numOfRowsFailed;

    #[Format('int32')]
    public int $numOfRowsWithWarning;

    #[Required]
    public string $status;
}
