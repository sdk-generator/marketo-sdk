<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Type;

/**
 * Type of content section
 *
 * Used by:
 * - UpdateLandingPageContentRequest.Type
 */
enum UpdateLandingPageContentRequestEnum: string
{
    case DynamicContent = 'DynamicContent';
    case Form = 'Form';
    case HTML = 'HTML';
    case Image = 'Image';
    case Rectangle = 'Rectangle';
    case RichText = 'RichText';
    case Snippet = 'Snippet';
}
