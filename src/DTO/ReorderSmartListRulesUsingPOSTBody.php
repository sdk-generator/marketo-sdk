<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ReorderSmartListRulesUsingPOSTBody extends DTO
{
    #[Required]
    public string $order;
}
