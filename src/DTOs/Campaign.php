<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\CampaignType;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class Campaign extends DTO
{
    public bool $active;

    #[Required]
    public string $createdAt;

    public string $description;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public string $name;

    #[Format('int32')]
    public int $programId;

    public string $programName;

    #[Required]
    public CampaignType $type;

    #[Required]
    public string $updatedAt;

    public string $workspaceName;
}
