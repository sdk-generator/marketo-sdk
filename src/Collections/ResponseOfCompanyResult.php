<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\CompanyResponse;
use \TypedArray\TypedCollection;

final class ResponseOfCompanyResult extends TypedCollection
{
    protected CompanyResponse $type;
}
