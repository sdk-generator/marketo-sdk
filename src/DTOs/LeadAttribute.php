<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class LeadAttribute extends DTO
{
    #[Required]
    public string $dataType;

    #[Required]
    public string $displayName;

    #[Required, Format('int32')]
    public int $id;

    #[Format('int32')]
    public int $length;

    public LeadMapAttribute $rest;

    public LeadMapAttribute $soap;
}
