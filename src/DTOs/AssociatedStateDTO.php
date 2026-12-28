<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class AssociatedStateDTO extends DTO
{
    public string $contentId;

    public string $externalId;

    public string $state;
}
