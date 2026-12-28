<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class UsedByRequestDto extends DTO
{
    #[Required]
    public string $assetId;

    #[Format('int32')]
    public int $pageIndex;

    #[Format('int32')]
    public int $pageSize;

    public string $type;
}
