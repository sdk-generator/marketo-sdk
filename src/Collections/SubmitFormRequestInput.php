<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\Form;
use \TypedArray\TypedCollection;

final class SubmitFormRequestInput extends TypedCollection
{
    protected Form $type;
}
