<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\TokenArray;
use \SDKRuntime\Models\DTO;

final class ScheduleCampaignData extends DTO
{
    public string $cloneToProgramName;

    public string $runAt;

    public TokenArray $tokens;
}
