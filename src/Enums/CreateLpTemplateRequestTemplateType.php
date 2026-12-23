<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum CreateLpTemplateRequestTemplateType: string
{
    case FreeForm = 'freeForm';
    case Guided = 'guided';
}
