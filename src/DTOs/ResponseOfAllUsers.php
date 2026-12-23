<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfAllUsersErrors, ResponseOfAllUsersUserRoleWorkspaces};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ResponseOfAllUsers extends DTO
{
    #[Required]
    public bool $apiOnly;

    #[Required]
    public string $emailAddress;

    public ResponseOfAllUsersErrors $errors;

    #[Required]
    public string $firstName;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public string $lastName;

    public ResponseOfAllUsersUserRoleWorkspaces $userRoleWorkspaces;

    #[Required]
    public string $userid;
}
