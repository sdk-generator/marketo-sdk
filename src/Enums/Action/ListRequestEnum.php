<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Action;

/**
 * Type of sync operation to perform
 *
 * Used by:
 * - SyncNamedAccountListRequest.Action
 */
enum ListRequestEnum: string
{
    case CreateOnly = 'createOnly';
    case UpdateOnly = 'updateOnly';
}
