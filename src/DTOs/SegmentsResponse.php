<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class SegmentsResponse extends DTO
{
    public string $createdAt;

    public string $description;

    public int $id;

    public string $name;

    #[Required, Format('int32')]
    public int $segmentationId;

    public string $updatedAt;

    public string $url;
}
