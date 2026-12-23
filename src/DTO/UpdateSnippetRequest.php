<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateSnippetRequest extends DTO
{
    public string $description;

    public string $isArchive;

    public string $name;
}
