<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class AddFormFieldVisibilityRequest extends DTO
{
    public FormFieldVisibilityRequest $visibilityRule;
}
