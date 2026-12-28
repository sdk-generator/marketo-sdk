<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{CampaignArray, ErrorArray, WarningArray};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfCampaign extends DTO
{
    #[Required]
    public ErrorArray $errors;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public CampaignArray $result;

    #[Required]
    public bool $success;

    #[Required]
    public WarningArray $warnings;
}
