<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum FormFieldVisibilityRequestRuleType: string
{
    case AlwaysShow = 'alwaysShow';
    case Hide = 'hide';
    case Show = 'show';
}
