<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\RuleType;

/**
 * Type of rule to apply
 *
 * Used by:
 * - FormFieldVisibilityRequest.RuleType
 */
enum VisibilityRequestEnum: string
{
    case AlwaysShow = 'alwaysShow';
    case Hide = 'hide';
    case Show = 'show';
}
