<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Status;

/**
 * User status
 *
 * Used by:
 * - ResponseOfInvitedUser.Status
 */
enum InvitedUserEnum: string
{
    case Pending = 'pending';
}
