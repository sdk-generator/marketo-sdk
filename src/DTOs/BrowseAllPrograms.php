<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\{Status, Type};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BrowseAllPrograms extends DTO
{
    #[Required]
    public string $channel;

    public string $createdAt;

    public string $description;

    #[Required]
    public Folder $folder;

    public int $id;

    public string $name;

    public string $sfdcId;

    public string $sfdcName;

    #[Required]
    public Status $status;

    #[Required]
    public Type $type;

    public string $updatedAt;

    public string $url;

    public string $workspace;
}
