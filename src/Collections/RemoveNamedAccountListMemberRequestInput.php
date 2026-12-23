<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\NamedAccount;
use \TypedArray\TypedCollection;

final class RemoveNamedAccountListMemberRequestInput extends TypedCollection
{
    protected NamedAccount $type;
}
