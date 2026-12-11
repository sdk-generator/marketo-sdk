<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Type;

/**
 * Type of dynamic content section
 *
 * Used by:
 * - UpdateSnippetDynamicContentRequest.Type
 */
enum DynamicContentRequestEnum: string
{
    case TypeofcontentEitherHTMLorText = 'Typeofcontent.Either\'HTML\'or\'Text\'';
}
