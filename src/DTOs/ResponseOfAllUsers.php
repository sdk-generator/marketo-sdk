<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, UserRoleWorkspaceArray};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ResponseOfAllUsers extends DTO
{
    #[Required]
    public bool $apiOnly;

    #[Required]
    public string $emailAddress;

    public ErrorArray $errors;

    #[Required]
    public string $firstName;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public string $lastName;

    public UserRoleWorkspaceArray $userRoleWorkspaces;

    #[Required]
    public string $userid;
}
