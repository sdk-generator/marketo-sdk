<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Action;

/**
 * Type of sync operation to perform. Defaults to createOrUpdate if unset
 *
 * Used by:
 * - SyncLeadRequest.Action
 */
enum LeadRequestEnum: string
{
    case CreateDuplicate = 'createDuplicate';
    case CreateOnly = 'createOnly';
    case CreateOrUpdate = 'createOrUpdate';
    case UpdateOnly = 'updateOnly';
}
