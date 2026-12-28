<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class FileResponse extends DTO
{
    #[Required]
    public string $createdAt;

    public string $description;

    #[Required]
    public FileFolder $folder;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public string $mimeType;

    #[Required]
    public string $name;

    #[Required, Format('int32')]
    public int $size;

    #[Required]
    public string $updatedAt;

    #[Required]
    public string $url;
}
