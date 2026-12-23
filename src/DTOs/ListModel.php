<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ListModel extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required, Format('int32')]
    public int $listId;

    #[Required]
    public string $updatedAt;
}
