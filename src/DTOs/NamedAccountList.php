<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ReasonArray;
use \MarketoSDK\Enums\CompanyResponseStatus;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class NamedAccountList extends DTO
{
    public string $createdAt;

    #[Required]
    public string $marketoGUID;

    public string $name;

    public ReasonArray $reasons;

    #[Required, Format('int32')]
    public int $seq;

    public CompanyResponseStatus $status;

    public string $type;

    public bool $updateable;

    public string $updatedAt;
}
