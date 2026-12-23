<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ActivityAttributes;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class Activity extends DTO
{
    #[Required]
    public string $activityDate;

    #[Required, Format('int32')]
    public int $activityTypeId;

    #[Required]
    public ActivityAttributes $attributes;

    public int $campaignId;

    #[Required]
    public int $id;

    #[Required]
    public int $leadId;

    public string $marketoGUID;

    public string $primaryAttributeValue;

    public int $primaryAttributeValueId;
}
