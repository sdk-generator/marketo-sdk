<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\NamedAccountList;
use \TypedArray\TypedCollection;

final class SyncNamedAccountListRequestInput extends TypedCollection
{
    protected NamedAccountList $type;
}
