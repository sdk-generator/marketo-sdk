<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\LpFormResponseThankYouList;
use \MarketoSDK\Enums\LpFormResponseStatus;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class LpFormResponse extends DTO
{
    #[Required]
    public string $buttonLabel;

    #[Required, Format('int32')]
    public int $buttonLocation;

    public string $createdAt;

    public string $description;

    #[Required]
    public Folder $folder;

    #[Required]
    public string $fontFamily;

    #[Required]
    public string $fontSize;

    public int $id;

    #[Required]
    public FormKnownVisitorDTO $knownVisitor;

    #[Required]
    public string $labelPosition;

    #[Required]
    public string $language;

    #[Required]
    public string $locale;

    public string $name;

    #[Required]
    public bool $progressiveProfiling;

    #[Required]
    public LpFormResponseStatus $status;

    #[Required]
    public LpFormResponseThankYouList $thankYouList;

    #[Required]
    public string $theme;

    public string $updatedAt;

    public string $url;

    #[Required]
    public string $waitingLabel;
}
