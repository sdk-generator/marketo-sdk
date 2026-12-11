<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Status;

/**
 * Status of the operation performed on the record
 *
 * Used by:
 * - CompanyResponse.Status
 * - CustomActivity.Status
 * - NamedAccount.Status
 * - NamedAccountList.Status
 * - SalesPerson.Status
 */
enum CompanyResponseEnum: string
{
    case Added = 'added';
    case Created = 'created';
    case Deleted = 'deleted';
    case Removed = 'removed';
    case Skipped = 'skipped';
    case Updated = 'updated';
}
