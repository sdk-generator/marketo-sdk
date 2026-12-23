<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfUserErrors, ResponseOfUserUserRoleWorkspaces};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ResponseOfUser extends DTO
{
    #[Required]
    public bool $apiOnly;

    #[Required]
    public string $emailAddress;

    public ResponseOfUserErrors $errors;

    #[Required]
    public string $expiresAt;

    #[Required, Format('int32')]
    public int $failedDeviceCode;

    #[Required, Format('int32')]
    public int $failedLogins;

    #[Required]
    public string $firstName;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public bool $isLocked;

    #[Required]
    public string $lastLoginAt;

    #[Required]
    public string $lastName;

    #[Required]
    public string $lockedReason;

    #[Required]
    public bool $optedIn;

    #[Required]
    public ResponseOfUserUserRoleWorkspaces $userRoleWorkspaces;

    #[Required]
    public string $userid;
}
