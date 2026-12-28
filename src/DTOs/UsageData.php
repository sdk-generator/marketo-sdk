<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\UserCountArray;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class UsageData extends DTO
{
    #[Required]
    public string $date;

    #[Format('int32')]
    public int $total;

    public UserCountArray $users;
}
