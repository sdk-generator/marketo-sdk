<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ChannelResponseProgressionStatuses;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ChannelResponse extends DTO
{
    #[Required]
    public string $applicableProgramType;

    #[Required]
    public string $createdAt;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public string $name;

    public ChannelResponseProgressionStatuses $progressionStatuses;

    #[Required]
    public string $updatedAt;
}
