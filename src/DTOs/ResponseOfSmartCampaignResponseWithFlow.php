<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, SmartCampaignResponseWithFlowArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfSmartCampaignResponseWithFlow extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public SmartCampaignResponseWithFlowArray $result;

    public bool $success;

    public Strings $warnings;
}
