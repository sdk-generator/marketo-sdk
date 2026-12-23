<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class Lead extends DTO
{
    #[Format('int32')]
    public int $id;

    public ProgramMembership $membership;

    public Reason $reason;

    public string $status;
}
