<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\UpdateLandingPageContentRequestType;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class UpdateLandingPageContentRequest extends DTO
{
    public string $backgroundColor;

    public string $borderColor;

    public string $borderStyle;

    public string $borderWidth;

    public string $height;

    public bool $hideDesktop;

    public bool $hideMobile;

    public string $imageOpenNewWindow;

    #[Format('int32')]
    public int $index;

    public string $left;

    public string $linkUrl;

    public string $opacity;

    public string $top;

    #[Required]
    public UpdateLandingPageContentRequestType $type;

    public string $value;

    public string $width;

    public string $zIndex;
}
