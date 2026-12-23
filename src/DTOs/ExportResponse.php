<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ExportResponse extends DTO
{
    public string $createdAt;

    public string $errorMsg;

    #[Required]
    public string $exportId;

    public string $fileChecksum;

    public int $fileSize;

    public string $finishedAt;

    public string $format;

    public int $numberOfRecords;

    public string $queuedAt;

    public string $startedAt;

    #[Required]
    public string $status;
}
