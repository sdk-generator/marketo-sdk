<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\{
    SmartCampaignResponseWithFlowQualificationRuleType, SmartCampaignResponseWithFlowQualificationRuleUnit,
    SmartCampaignResponseWithFlowStatus, SmartCampaignResponseWithFlowType
};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class SmartCampaignResponseWithFlow extends DTO
{
    public string $computedUrl;

    #[Required]
    public string $createdAt;

    #[Required]
    public string $description;

    public Flow $flow;

    #[Required, Format('int32')]
    public int $flowId;

    #[Required]
    public Folder $folder;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public bool $isActive;

    #[Required]
    public bool $isCommunicationLimitEnabled;

    #[Required]
    public bool $isRequestable;

    #[Required]
    public bool $isSystem;

    #[Required, Format('int32')]
    public int $maxMembers;

    #[Required]
    public string $name;

    #[Format('int32')]
    public int $parentProgramId;

    #[Required]
    public int $qualificationRuleInterval;

    #[Required]
    public SmartCampaignResponseWithFlowQualificationRuleType $qualificationRuleType;

    #[Required]
    public SmartCampaignResponseWithFlowQualificationRuleUnit $qualificationRuleUnit;

    #[Required]
    public Recurrence $recurrence;

    #[Required, Format('int32')]
    public int $smartListId;

    #[Required]
    public SmartCampaignResponseWithFlowStatus $status;

    #[Required]
    public SmartCampaignResponseWithFlowType $type;

    #[Required]
    public string $updatedAt;

    #[Required]
    public string $workspace;
}
