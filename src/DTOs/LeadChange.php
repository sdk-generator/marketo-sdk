<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{LeadChangeAttributes, LeadChangeFields};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class LeadChange extends DTO
{
    #[Required]
    public string $activityDate;

    #[Required, Format('int32')]
    public int $activityTypeId;

    #[Required]
    public LeadChangeAttributes $attributes;

    public int $campaignId;

    public LeadChangeFields $fields;

    #[Required]
    public int $id;

    #[Required]
    public int $leadId;

    public string $marketoGUID;
}
