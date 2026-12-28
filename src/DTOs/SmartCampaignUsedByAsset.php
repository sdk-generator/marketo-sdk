<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class SmartCampaignUsedByAsset extends DTO
{
    #[Format('int32')]
    public int $accessZoneId;

    public string $compType;

    #[Required]
    public int $id;

    #[Required]
    public string $name;

    #[Format('int32')]
    public int $programId;

    public string $status;

    public string $subType;

    public string $updatedAt;
}
