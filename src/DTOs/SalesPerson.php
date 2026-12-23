<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\SalesPersonReasons;
use \MarketoSDK\Enums\SalesPersonStatus;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class SalesPerson extends DTO
{
    public int $id;

    public SalesPersonReasons $reasons;

    #[Format('int32')]
    public int $seq;

    public SalesPersonStatus $status;
}
