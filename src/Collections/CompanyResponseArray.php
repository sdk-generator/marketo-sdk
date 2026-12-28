<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\CompanyResponse;
use \TypedArray\TypedCollection;

final class CompanyResponseArray extends TypedCollection
{
    protected CompanyResponse $type;
}
