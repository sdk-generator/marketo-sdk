<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ProgramResponseCosts, ProgramResponseTags};
use \MarketoSDK\Enums\{Status, Type8};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProgramResponse extends DTO
{
    #[Required]
    public string $channel;

    #[Required]
    public ProgramResponseCosts $costs;

    public string $createdAt;

    public string $description;

    public string $endDate;

    #[Required]
    public Folder $folder;

    public int $id;

    public string $name;

    public string $sfdcId;

    public string $sfdcName;

    public string $startDate;

    #[Required]
    public Status $status;

    #[Required]
    public ProgramResponseTags $tags;

    #[Required]
    public Type8 $type;

    public string $updatedAt;

    public string $url;

    public string $workspace;
}
