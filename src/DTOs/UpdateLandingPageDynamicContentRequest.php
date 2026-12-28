<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdateLandingPageDynamicContentRequest extends DTO
{
    public string $backgroundColor;

    public string $borderColor;

    public string $borderStyle;

    public string $borderWidth;

    public string $height;

    public bool $hideDesktop;

    public bool $hideMobile;

    public string $imageOpenNewWindow;

    public string $left;

    public string $linkUrl;

    public string $opacity;

    public string $segment;

    public string $top;

    public string $type;

    public string $value;

    public string $width;

    public string $zIndex;
}
