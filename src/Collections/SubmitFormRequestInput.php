<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\Form;
use \TypedArray\TypedCollection;

final class SubmitFormRequestInput extends TypedCollection
{
    protected Form $type;
}
