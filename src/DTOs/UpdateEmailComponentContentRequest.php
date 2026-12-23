<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\UpdateEmailComponentContentRequestType;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class UpdateEmailComponentContentRequest extends DTO
{
    public string $altText;

    public string $externalUrl;

    #[Format('int32')]
    public int $height;

    public string $image;

    public string $linkUrl;

    public bool $overWrite;

    public string $style;

    public string $textValue;

    #[Required]
    public UpdateEmailComponentContentRequestType $type;

    #[Required]
    public string $value;

    public string $videoUrl;

    #[Format('int32')]
    public int $width;
}
