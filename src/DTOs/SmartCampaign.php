<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class SmartCampaign extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required, Format('int32')]
    public int $smartCampaignId;

    #[Required]
    public string $updatedAt;
}
