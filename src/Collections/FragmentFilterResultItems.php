<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\FragmentContentDTO;
use \TypedArray\TypedCollection;

final class FragmentFilterResultItems extends TypedCollection
{
    protected FragmentContentDTO $type;
}
