<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Action;

/**
 * The state transition action to perform on the asset
 *
 * Used by:
 * - StateTransitionRequest.Action
 */
enum TransitionRequestEnum: string
{
    case Approve = 'approve';
    case CreateDraft = 'create_draft';
    case Discard = 'discard';
    case Unapprove = 'unapprove';
}
