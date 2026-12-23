<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\SalesPerson;
use \TypedArray\TypedCollection;

final class DeleteSalesPersonRequestInput extends TypedCollection
{
    protected SalesPerson $type;
}
