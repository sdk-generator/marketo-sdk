<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\FlowStepStepChoice;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class FlowStep extends DTO
{
    #[Required, Format('int32')]
    public int $activityTypeId;

    #[Required]
    public string $activityTypeName;

    #[Required, Format('int32')]
    public int $id;

    public FlowStepStepChoice $stepChoice;
}
