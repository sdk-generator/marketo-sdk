<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{AttributeArray, ErrorArray};
use \MarketoSDK\Enums\CompanyResponseStatus;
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
    public AttributeArray $attributes;

    #[Required]
    public ErrorArray $errors;

    #[Required]
    public int $id;

    #[Required]
    public int $leadId;

    public string $marketoGUID;

    #[Required]
    public string $primaryAttributeValue;

    public CompanyResponseStatus $status;
}
