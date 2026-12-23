<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{CustomActivityAttributes, CustomActivityErrors};
use \MarketoSDK\Enums\CustomActivityStatus;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class CustomActivity extends DTO
{
    #[Required]
    public string $activityDate;

    #[Required, Format('int32')]
    public int $activityTypeId;

    public string $apiName;

    #[Required]
    public CustomActivityAttributes $attributes;

    #[Required]
    public CustomActivityErrors $errors;

    #[Required]
    public int $id;

    #[Required]
    public int $leadId;

    public string $marketoGUID;

    #[Required]
    public string $primaryAttributeValue;

    public CustomActivityStatus $status;
}
