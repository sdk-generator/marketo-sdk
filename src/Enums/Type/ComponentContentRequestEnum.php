<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Type;

/**
 * Type of content to set for the section.
 *
 * Used by:
 * - UpdateEmailComponentContentRequest.Type
 * - UpdateEmailDynamicContentRequest.Type
 */
enum ComponentContentRequestEnum: string
{
    case DynamicContent = 'DynamicContent';
    case Snippet = 'Snippet';
    case Text = 'Text';
}
