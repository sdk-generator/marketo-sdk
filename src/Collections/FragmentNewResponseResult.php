<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\FragmentDetailDTO;
use \TypedArray\TypedCollection;

final class FragmentNewResponseResult extends TypedCollection
{
    protected FragmentDetailDTO $type;
}
