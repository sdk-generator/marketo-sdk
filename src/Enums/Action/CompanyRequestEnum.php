<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Action;

/**
 * Type of sync operation to perform
 *
 * Used by:
 * - SyncCompanyRequest.Action
 * - SyncCustomObjectRequest.Action
 * - SyncCustomObjectTypeRequest.Action
 * - SyncNamedAccountRequest.Action
 * - SyncSalesPersonRequest.Action
 */
enum CompanyRequestEnum: string
{
    case CreateOnly = 'createOnly';
    case CreateOrUpdate = 'createOrUpdate';
    case UpdateOnly = 'updateOnly';
}
