<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\UpdateFieldPosition;
use \TypedArray\TypedCollection;

final class ReArrangeRequestPositions extends TypedCollection
{
    protected UpdateFieldPosition $type;
}
