<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\Company;
use \TypedArray\TypedCollection;

final class DeleteCompanyRequestInput extends TypedCollection
{
    protected Company $type;
}
