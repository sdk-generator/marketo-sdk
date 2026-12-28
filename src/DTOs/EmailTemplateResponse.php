<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\EmailResponseVersion;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class EmailTemplateResponse extends DTO
{
    public string $createdAt;

    public string $description;

    #[Required]
    public Folder $folder;

    public int $id;

    public string $name;

    #[Required]
    public string $status;

    public string $updatedAt;

    public string $url;

    #[Format('int32')]
    public EmailResponseVersion $version;

    public string $workspace;
}
