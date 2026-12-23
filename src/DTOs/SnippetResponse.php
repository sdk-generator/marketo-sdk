<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SnippetResponse extends DTO
{
    public string $createdAt;

    public string $description;

    #[Required]
    public SnippetFolder $folder;

    public int $id;

    public string $name;

    #[Required]
    public string $status;

    public string $updatedAt;

    public string $url;

    public string $workspace;
}
