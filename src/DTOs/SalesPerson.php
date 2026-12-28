<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ReasonArray;
use \MarketoSDK\Enums\CompanyResponseStatus;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class SalesPerson extends DTO
{
    public int $id;

    public ReasonArray $reasons;

    #[Format('int32')]
    public int $seq;

    public CompanyResponseStatus $status;
}
