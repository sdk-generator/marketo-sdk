<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class CreateLandingPageRequest extends DTO
{
    public string $customHeadHTML;

    public string $description;

    public string $facebookOgTags;

    #[Required]
    public Folder $folder;

    public string $keywords;

    public bool $mobileEnabled;

    #[Required]
    public string $name;

    public bool $prefillForm;

    public string $robots;

    #[Required, Format('int32')]
    public int $template;

    public string $title;

    public string $urlPageName;

    public string $workspace;
}
