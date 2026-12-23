<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\CompanyResponseReasons;
use \MarketoSDK\Enums\CompanyResponseStatus;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class CompanyResponse extends DTO
{
    #[Required]
    public int $id;

    public CompanyResponseReasons $reasons;

    #[Required, Format('int32')]
    public int $seq;

    public CompanyResponseStatus $status;
}
