<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{CostsArray, TagsArray};
use \MarketoSDK\Enums\{BrowseAllProgramsStatus, ProgramResponseType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProgramResponse extends DTO
{
    #[Required]
    public string $channel;

    #[Required]
    public CostsArray $costs;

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
    public BrowseAllProgramsStatus $status;

    #[Required]
    public TagsArray $tags;

    #[Required]
    public ProgramResponseType $type;

    public string $updatedAt;

    public string $url;

    public string $workspace;
}
