<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateLpFormRequest extends DTO
{
    public string $description;

    #[Required]
    public Folder $folder;

    public string $fontFamily;

    public string $fontSize;

    public FormKnownVisitorDTO $knownVisitor;

    public string $labelPosition;

    public string $language;

    public string $locale;

    public string $name;

    public bool $progressiveProfiling;

    public string $theme;
}
