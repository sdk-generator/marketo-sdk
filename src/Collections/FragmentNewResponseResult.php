<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\FragmentDetailDTO;
use \TypedArray\TypedCollection;

final class FragmentNewResponseResult extends TypedCollection
{
    protected FragmentDetailDTO $type;
}
