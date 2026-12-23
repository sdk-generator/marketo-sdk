<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\Type3;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateLandingPageContentRequest extends DTO
{
    public string $backgroundColor;

    public string $borderColor;

    public string $borderStyle;

    public string $borderWidth;

    #[Required]
    public string $contentId;

    public string $height;

    public bool $hideDesktop;

    public bool $hideMobile;

    public string $imageOpenNewWindow;

    public string $left;

    public string $linkUrl;

    public string $opacity;

    public string $top;

    #[Required]
    public Type3 $type;

    public string $value;

    public string $width;

    public string $zIndex;
}
