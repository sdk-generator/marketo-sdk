<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FragmentSettingsDTO extends DTO
{
    public string $fragmentSubType;

    #[Required]
    public string $fragmentType;

    #[Required]
    public Strings $supportedChannels;
}
