<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\CreateLandingPageContentRequestType;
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
    public CreateLandingPageContentRequestType $type;

    public string $value;

    public string $width;

    public string $zIndex;
}
