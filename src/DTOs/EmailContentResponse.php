<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class EmailContentResponse extends DTO
{
    #[Required]
    public string $contentType;

    #[Required]
    public string $htmlId;

    #[Format('int32')]
    public int $index;

    public bool $isLocked;

    public string $parentHtmlId;

    #[Required]
    public stdClass $value;
}
