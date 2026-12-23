<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class ProgramMemberData extends DTO
{
    #[Required]
    public int $leadId;

    #[Wire('{fieldApiName2}')]
    public string $FieldApiName2;

    #[Wire('{fieldApiName}'), Required]
    public string $FieldApiName;
}
