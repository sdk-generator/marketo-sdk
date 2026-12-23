<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \SDKRuntime\Models\DTO;

final class Company extends DTO
{
    public string $company;

    public string $externalCompanyId;

    public int $id;
}
