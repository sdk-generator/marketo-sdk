<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdateFormMetaDataRequest extends DTO
{
    public string $customCss;

    public string $description;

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
