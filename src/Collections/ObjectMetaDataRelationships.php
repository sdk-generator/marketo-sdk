<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\ObjectRelation;
use \TypedArray\TypedCollection;

final class ObjectMetaDataRelationships extends TypedCollection
{
    protected ObjectRelation $type;
}
