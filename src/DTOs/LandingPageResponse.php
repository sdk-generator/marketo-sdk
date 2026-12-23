<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class LandingPageResponse extends DTO
{
    public string $URL;

    public string $computedUrl;

    public string $createdAt;

    #[Required]
    public string $customHeadHTML;

    public string $description;

    public string $destinationUrl;

    #[Required]
    public string $facebookOgTags;

    public Folder $folder;

    public bool $formPrefill;

    public int $id;

    public string $keywords;

    public bool $mobileEnabled;

    public string $name;

    #[Required]
    public string $robots;

    public string $status;

    #[Format('int32')]
    public int $template;

    #[Required]
    public string $title;

    public string $updatedAt;

    public string $workspace;
}
