<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\FolderResponseFolderType;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class FolderResponse extends DTO
{
    #[Format('int32')]
    public int $accessZoneId;

    #[Required]
    public string $createdAt;

    public string $description;

    #[Required]
    public Folder $folderId;

    #[Required]
    public FolderResponseFolderType $folderType;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public bool $isArchive;

    public bool $isSystem;

    #[Required]
    public string $name;

    #[Required]
    public Folder $parent;

    #[Required]
    public string $path;

    #[Required]
    public string $updatedAt;

    #[Required]
    public string $url;

    public string $workspace;
}
