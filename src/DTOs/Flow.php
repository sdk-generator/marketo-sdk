<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\FlowStepArray;
use \SDKRuntime\Models\DTO;

final class Flow extends DTO
{
    public FlowStepArray $steps;
}
