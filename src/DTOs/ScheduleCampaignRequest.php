<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ScheduleCampaignRequest extends DTO
{
    public ScheduleCampaignData $input;
}
