<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\NamedAccountList;
use \TypedArray\TypedCollection;

final class DeleteNamedAccountListRequestInput extends TypedCollection
{
    protected NamedAccountList $type;
}
