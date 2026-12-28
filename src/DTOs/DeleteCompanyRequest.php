<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\CompanyArray;
use \SDKRuntime\Models\DTO;

final class DeleteCompanyRequest extends DTO
{
    public string $deleteBy;

    public CompanyArray $input;
}
