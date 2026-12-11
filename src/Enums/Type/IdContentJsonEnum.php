<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Type;

/**
 * Used by:
 * - Rest.Asset.V1.Snippet.ById.ContentJson.Post.Query.Type
 */
enum IdContentJsonEnum: string
{
    case DynamicContent = 'DynamicContent';
    case HTML = 'HTML';
    case Text = 'Text';
}
