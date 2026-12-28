<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ImportProgramMemberResponse extends DTO
{
    #[Required, Format('int32')]
    public int $batchId;

    #[Required]
    public string $importId;

    #[Required]
    public string $status;
}
