<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfSmartCampaignResponseWithFlowErrors, ResponseOfSmartCampaignResponseWithFlowResult, Strings
};
use \SDKRuntime\Models\DTO;

final class ResponseOfSmartCampaignResponseWithFlow extends DTO
{
    public ResponseOfSmartCampaignResponseWithFlowErrors $errors;

    public string $requestId;

    public ResponseOfSmartCampaignResponseWithFlowResult $result;

    public bool $success;

    public Strings $warnings;
}
