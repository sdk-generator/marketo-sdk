<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Type;

/**
 * Used by:
 * - Rest.Asset.V1.Email.ById.FullContentJson.Get.Query.Type
 */
enum FullContentJsonEnum: string
{
    case HTML = 'HTML';
    case Text = 'Text';
}
