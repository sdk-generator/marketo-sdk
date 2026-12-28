<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class ExportLeadFilter extends DTO
{
    public DateRange $createdAt;

    #[Format('int32')]
    public int $smartListId;

    public string $smartListName;

    #[Format('int32')]
    public int $staticListId;

    public string $staticListName;

    public DateRange $updatedAt;
}
