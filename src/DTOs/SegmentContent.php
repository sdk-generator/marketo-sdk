<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class SegmentContent extends DTO
{
    #[Required]
    public stdClass $content;

    public string $followupType;

    public string $followupValue;

    #[Required, Format('int32')]
    public int $segmentId;

    #[Required]
    public string $segmentName;

    #[Required]
    public string $type;
}
