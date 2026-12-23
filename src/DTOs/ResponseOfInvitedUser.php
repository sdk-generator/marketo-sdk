<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ResponseOfInvitedUserErrors;
use \SDKRuntime\Attributes\{Format, Required, Wire};
use \SDKRuntime\Models\DTO;

final class ResponseOfInvitedUser extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $emailAddress;

    public ResponseOfInvitedUserErrors $errors;

    #[Required]
    public string $expiresAt;

    #[Required]
    public string $firstName;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public string $lastName;

    #[Wire('status')]
    public const string STATUS = 'pending';

    #[Required]
    public string $subscriptionId;

    #[Required]
    public string $updatedAt;

    #[Required]
    public string $userid;
}
