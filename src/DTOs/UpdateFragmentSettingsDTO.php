<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\Strings;
use \SDKRuntime\Models\DTO;

final class UpdateFragmentSettingsDTO extends DTO
{
    public string $fragmentSubType;

    public string $fragmentType;

    public Strings $supportedChannels;
}
