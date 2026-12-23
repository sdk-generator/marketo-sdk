<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\InviteUserRequestUserRoleWorkspaces;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class InviteUserRequest extends DTO
{
    public bool $apiOnly;

    #[Required, Pattern('^("?)(?:[^"])(?:[-\\w.!#$%&\\\'*+\\/=?^_`{|}~])*\\1@(\\w[-\\w]{0,62}\\.)+[A-Za-z]{2,63}$'), Length(min: 1, max: 2147483647)]
    public string $emailAddress;

    public string $expiresAt;

    #[Required]
    public string $firstName;

    #[Required]
    public string $lastName;

    public string $reason;

    #[Required]
    public InviteUserRequestUserRoleWorkspaces $userRoleWorkspaces;

    public string $userid;
}
