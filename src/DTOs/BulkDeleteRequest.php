<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BulkDeleteRequest extends DTO
{
    #[Required]
    public Strings $assetIds;

    public bool $ignoreUsedBy;
}
