<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdateLandingPageRequest extends DTO
{
    public string $customHeadHTML;

    public string $description;

    public string $facebookOgTags;

    public string $keywords;

    public string $metaTagsDescription;

    public bool $mobileEnabled;

    public string $name;

    public string $robots;

    public string $styleOverRide;

    public string $title;

    public string $urlPageName;
}
