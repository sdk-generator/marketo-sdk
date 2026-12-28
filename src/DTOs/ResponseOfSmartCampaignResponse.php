<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, SmartCampaignResponseArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfSmartCampaignResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public SmartCampaignResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
