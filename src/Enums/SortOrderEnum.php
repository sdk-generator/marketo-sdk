<?php

declare(strict_types=1);

namespace MarketoSDK\Enums;

/**
 * Used by:
 * - Rest.Asset.V2.Email.Filter.Get.Query.SortOrder
 * - Rest.Asset.V2.Emailtemplate.Filter.Get.Query.SortOrder
 * - Rest.Asset.V2.Fragment.Filter.Get.Query.SortOrder
 */
enum SortOrderEnum: string
{
    case ASC = 'ASC';
    case DESC = 'DESC';
}
