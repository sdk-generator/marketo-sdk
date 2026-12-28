<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, SmartCampaignUsedByArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfSmartCampaignUsedBy extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public SmartCampaignUsedByArray $result;

    public bool $success;

    public Strings $warnings;
}
